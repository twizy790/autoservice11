<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        return view('admin.appointments.index', [
            'appointments' => Appointment::query()
                ->with('service', 'user')
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest('appointment_date')
                ->latest('appointment_time')
                ->paginate(20)
                ->withQueryString(),
            'currentStatus' => $status,
            'statuses' => Appointment::statuses(),
        ]);
    }

    public function edit(Appointment $appointment): View
    {
        $appointment->load('service', 'user');

        return view('admin.appointments.edit', [
            'appointment' => $appointment,
            'statuses' => Appointment::statuses(),
        ]);
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'status' => ['required', Rule::in(array_keys(Appointment::statuses()))],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $slotBusy = Appointment::query()
            ->activeSlot()
            ->whereKeyNot($appointment->id)
            ->where('service_id', $appointment->service_id)
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->exists();

        if ($slotBusy) {
            return back()
                ->withInput()
                ->withErrors(['appointment_time' => 'На это время уже есть другая активная запись.']);
        }

        $appointment->update($validated);

        return redirect()->route('admin.appointments.index')->with('success', 'Запись обновлена.');
    }
}
