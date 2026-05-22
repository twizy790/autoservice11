<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews.index', [
            'reviews' => Review::query()->with('user')->latest()->paginate(20),
        ]);
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'min:20', 'max:1500'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'text' => $validated['text'],
            'is_visible' => (bool) ($validated['is_visible'] ?? false),
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Отзыв обновлен.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Отзыв удален.');
    }
}
