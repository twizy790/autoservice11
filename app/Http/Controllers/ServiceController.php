<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('services.index', [
            'services' => Service::query()
                ->active()
                ->orderBy('category')
                ->orderBy('name')
                ->get()
                ->groupBy(fn (Service $service) => $service->category ?: 'Обслуживание'),
        ]);
    }

    public function show(Service $service): View
    {
        abort_unless($service->is_active, 404);

        return view('services.show', [
            'service' => $service,
            'relatedServices' => Service::query()
                ->active()
                ->whereKeyNot($service->id)
                ->where('category', $service->category)
                ->take(3)
                ->get(),
        ]);
    }
}
