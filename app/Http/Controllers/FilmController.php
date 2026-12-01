<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilmController extends Controller
{
    public function index(Request $request): View
    {
        $films = Film::with(['country', 'categories'])
            ->when($request->integer('country_id'), function ($query, $countryId) {
                $query->where('country_id', $countryId);
            })
            ->when($request->integer('category_id'), function ($query, $categoryId) {
                $query->whereHas('categories', function ($q) use ($categoryId) {
                    $q->where('categories.id', $categoryId);
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $countries = Country::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.films.index', compact('films', 'countries', 'categories'));
    }

    public function create(): View
    {
        return $this->form(new Film());
    }

    public function store(Request $request): RedirectResponse
    {
        Film::create($this->validateData($request));

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм добавлен.');
    }

    public function edit(Film $film): View
    {
        return $this->form($film);
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        $film->update($this->validateData($request));

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм изменён.');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $film->delete(); // мягкое удаление

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм удалён.');
    }

    private function form(Film $film): View
    {
        $countries = Country::orderBy('name')->get();

        return view('admin.films.form', compact('film', 'countries'));
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'between:1,65535'],
            'year_of_issue' => ['required', 'integer', 'between:1901,2155'],
            'age' => ['required', 'integer', 'between:0,18'],
            'link_img' => ['nullable', 'url', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url', 'max:255'],
            'link_video' => ['required', 'url', 'max:255'],
        ]);
    }
}