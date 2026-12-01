<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(): View
    {
        $countries = Country::orderBy('id')->paginate(10);

        return view('admin.countries.index', compact('countries'));
    }

    public function create(): View
    {
        return view('admin.countries.form', ['country' => new Country()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:countries,name'],
        ]);

        Country::create($data);

        return redirect()->route('admin.countries.index')
            ->with('success', 'Страна добавлена.');
    }

    public function edit(Country $country): View
    {
        return view('admin.countries.form', compact('country'));
    }

    public function update(Request $request, Country $country): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('countries', 'name')->ignore($country->id)],
        ]);

        $country->update($data);

        return redirect()->route('admin.countries.index')
            ->with('success', 'Страна изменена.');
    }

    public function destroy(Country $country): RedirectResponse
    {
        // нельзя удалить страну, на которую ссылаются фильмы
        if ($country->films()->withTrashed()->exists()) {
            return redirect()->route('admin.countries.index')
                ->with('error', 'Нельзя удалить страну: к ней привязаны фильмы.');
        }

        $country->delete();

        return redirect()->route('admin.countries.index')
            ->with('success', 'Страна удалена.');
    }
}