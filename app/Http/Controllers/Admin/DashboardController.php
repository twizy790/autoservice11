<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Article;
use App\Models\Review;
use App\Models\Service;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $completedAppointments = Appointment::query()
            ->with('service')
            ->where('status', Appointment::STATUS_COMPLETED)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'services' => Service::query()->count(),
                'appointments' => Appointment::query()->count(),
                'pending_reviews' => Review::query()->where('is_visible', false)->count(),
                'clients' => User::query()->where('role', 'client')->count(),
                'subscribers' => Subscriber::query()->where('is_active', true)->count(),
                'articles' => Article::query()->count(),
                'revenue' => $completedAppointments->sum(fn (Appointment $appointment) => (float) ($appointment->service?->price ?? 0)),
            ],
            'recentAppointments' => Appointment::query()
                ->with('service', 'user')
                ->latest()
                ->take(8)
                ->get(),
            'latestReviews' => Review::query()
                ->with('user')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
