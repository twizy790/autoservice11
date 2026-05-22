<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function create(Request $request): View
    {
        return view('appointments.create', [
            'services' => Service::query()->active()->orderBy('name')->get(),
            'selectedServiceId' => $request->integer('service'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')->where('is_active', true)],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:50'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'car_model' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $slotBusy = Appointment::query()
            ->activeSlot()
            ->where('service_id', $validated['service_id'])
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->exists();

        if ($slotBusy) {
            return back()
                ->withInput()
                ->withErrors(['appointment_time' => 'Выбранное время уже занято. Выберите другой слот.']);
        }

        $user = $request->user();

        Appointment::query()->create([
            'user_id' => $user?->id,
            'service_id' => $validated['service_id'],
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => Appointment::STATUS_NEW,
            'notes' => $validated['notes'] ?? null,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?: $user?->email,
            'car_model' => $validated['car_model'] ?? null,
        ]);

        $message = 'Заявка отправлена. Менеджер свяжется с вами для подтверждения записи.';

        if ($user) {
            return redirect()->route('appointments.index')->with('success', $message);
        }

        return redirect()->route('appointments.create')->with('success', $message);
    }

    public function index(Request $request): View
    {
        return view('appointments.index', [
            'appointments' => $request->user()
                ->appointments()
                ->with('service')
                ->latest('appointment_date')
                ->latest('appointment_time')
                ->paginate(10),
            'statuses' => Appointment::statuses(),
        ]);
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless($appointment->user_id === $request->user()->id, 403);

        if (!in_array($appointment->status, [Appointment::STATUS_NEW, Appointment::STATUS_CONFIRMED], true)) {
            return back()->withErrors(['appointment' => 'Эту запись уже нельзя отменить из личного кабинета.']);
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        return redirect()->route('appointments.index')->with('success', 'Запись отменена.');
    }
}
