<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('reviews.index', [
            'reviews' => Review::query()
                ->with('user')
                ->visible()
                ->latest()
                ->paginate(12),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'min:20', 'max:1500'],
        ]);

        $request->user()->reviews()->create([
            'rating' => $validated['rating'],
            'text' => $validated['text'],
            'is_visible' => false,
        ]);

        return redirect()->route('reviews.index')->with('success', 'Отзыв отправлен на модерацию.');
    }
}
