<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryFilmController extends Controller
{
    public function index(Film $film): View
    {
        $categories = $film->categories()->orderBy('name')->get();

        return view('admin.films.categories.index', compact('film', 'categories'));
    }

    public function create(Film $film): View
    {
        // только те жанры, которых у фильма ещё нет
        $categories = Category::whereNotIn('id', $film->categories()->pluck('categories.id'))
            ->orderBy('name')
            ->get();

        return view('admin.films.categories.create', compact('film', 'categories'));
    }

    public function store(Request $request, Film $film): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => [
                'required', 'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::unique('category_films', 'category_id')->where('film_id', $film->id),
            ],
        ]);

        $film->categories()->attach($data['category_id']);

        return redirect()->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр добавлен к фильму.');
    }

    public function destroy(Film $film, Category $category): RedirectResponse
    {
        // удаляется только связь, сам жанр остаётся
        $film->categories()->detach($category->id);

        return redirect()->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр удалён у фильма.');
    }
}