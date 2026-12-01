<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::with('parent')->orderBy('id')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return $this->form(new Category());
    }

    public function store(Request $request): RedirectResponse
    {
        Category::create($this->validateData($request, new Category()));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Жанр добавлен.');
    }

    public function edit(Category $category): View
    {
        return $this->form($category);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validateData($request, $category));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Жанр изменён.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // нельзя удалить жанр, у которого есть дочерние
        if ($category->children()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Сначала удалите или перенесите дочерние жанры.');
        }

        $category->delete(); // мягкое удаление

        return redirect()->route('admin.categories.index')
            ->with('success', 'Жанр удалён.');
    }

    private function form(Category $category): View
    {
        $parents = Category::whereNotIn('id', $this->excludedIds($category))
            ->orderBy('name')
            ->get();

        return view('admin.categories.form', compact('category', 'parents'));
    }

    private function validateData(Request $request, Category $category): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:150',
                Rule::unique('categories', 'name')->ignore($category->id)->whereNull('deleted_at'),
            ],
            'parent_id' => [
                'nullable', 'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::notIn($this->excludedIds($category)),
            ],
        ]);
    }

    // сам жанр и все его потомки не могут быть его родителем
    private function excludedIds(Category $category): array
    {
        if (! $category->exists) {
            return [];
        }

        $ids = [$category->id];
        $level = [$category->id];

        while ($level) {
            $level = Category::whereIn('parent_id', $level)
                ->whereNotIn('id', $ids)
                ->pluck('id')
                ->all();

            $ids = array_merge($ids, $level);
        }

        return $ids;
    }
}