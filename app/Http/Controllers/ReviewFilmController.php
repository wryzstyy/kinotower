<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewFilmController extends Controller
{
    // все отзывы или отзывы выбранного фильма
    public function index(?Film $film = null): View
    {
        $reviews = Review::with([
                'film' => fn ($query) => $query->withTrashed(),
                'user' => fn ($query) => $query->withTrashed(),
            ])
            ->when($film, fn ($query) => $query->where('film_id', $film->id))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.reviews.index', compact('reviews', 'film'));
    }

    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => 1]);

        return back()->with('success', 'Отзыв одобрен.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete(); // мягкое удаление

        return back()->with('success', 'Отзыв удалён.');
    }
}