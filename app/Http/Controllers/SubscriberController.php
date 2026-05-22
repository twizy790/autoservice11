<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        Subscriber::query()->updateOrCreate(
            ['email' => $validated['email']],
            ['is_active' => true, 'subscribed_at' => now()]
        );

        return back()->with('success', 'Подписка оформлена. Новые акции и новости будут приходить на почту.');
    }
}
