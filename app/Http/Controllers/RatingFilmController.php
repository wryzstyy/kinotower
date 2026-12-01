<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RatingFilmController extends Controller
{
    // все оценки или оценки выбранного фильма
    public function index(?Film $film = null): View
    {
        $ratings = Rating::with([
                'film' => fn ($query) => $query->withTrashed(),
                'user' => fn ($query) => $query->withTrashed(),
            ])
            ->when($film, fn ($query) => $query->where('film_id', $film->id))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);

        $average = $film?->ratings()->avg('ball');

        return view('admin.ratings.index', compact('ratings', 'film', 'average'));
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete(); // у оценок нет мягкого удаления

        return back()->with('success', 'Оценка удалена.');
    }
}