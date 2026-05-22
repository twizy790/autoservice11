<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Service;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'servicesCount' => Service::query()->active()->count(),
            'reviewsCount' => Review::query()->visible()->count(),
        ]);
    }

    public function contacts(): View
    {
        return view('pages.contacts');
    }
}
