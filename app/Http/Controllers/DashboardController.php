<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('dashboard', [
            'appointments' => $request->user()
                ->appointments()
                ->with('service')
                ->latest('appointment_date')
                ->latest('appointment_time')
                ->paginate(8),
            'statuses' => Appointment::statuses(),
        ]);
    }
}
