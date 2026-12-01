<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $params = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'size' => ['nullable', 'integer', 'min:1'],
            'sortBy' => ['nullable', 'in:name,year,rating'],
            'sortDir' => ['nullable', 'in:asc,desc'],
            'category' => ['nullable', 'integer', 'min:0'],
            'country' => ['nullable', 'integer', 'min:0'],
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $page = (int) ($params['page'] ?? 1);
        $size = (int) ($params['size'] ?? 10);
        $sortDir = $params['sortDir'] ?? 'asc';
        $category = (int) ($params['category'] ?? 0);
        $country = (int) ($params['country'] ?? 0);
        $search = $params['search'] ?? null;

        $sortColumn = [
            'name' => 'name',
            'year' => 'year_of_issue',
            'rating' => 'ratings_avg_ball',
        ][$params['sortBy'] ?? 'name'];

        $films = $this->query()
            ->when($category, fn ($query) => $query->whereHas(
                'categories',
                fn ($q) => $q->where('categories.id', $category)
            ))
            ->when($country, fn ($query) => $query->where('country_id', $country))
            ->when($search !== null, fn ($query) => $query->where(
                'name',
                'like',
                '%'.addcslashes($search, '%_\\').'%'
            ))
            ->orderBy($sortColumn, $sortDir)
            ->orderBy('id')
            ->paginate($size, ['*'], 'page', $page);

        $items = collect($films->items())->map(fn (Film $film) => $this->format($film));

        return response()->json([
            'page' => $page,
            'size' => $items->count(),
            'total' => $films->total(),
            'films' => $items,
        ]);
    }

    public function show(Film $film): JsonResponse
    {
        $film = $this->query()->findOrFail($film->id);

        return response()->json($this->format($film));
    }

    public function reviews(Film $film): JsonResponse
    {
        $reviews = $film->reviews()
            ->where('is_approved', 1)
            ->with(['user' => fn ($query) => $query->withTrashed()])
            ->orderBy('id')
            ->get()
            ->map(fn (Review $review) => [
                'id' => $review->id,
                'user' => [
                    'id' => $review->user->id,
                    'fio' => $review->user->fio,
                ],
                'message' => $review->message,
                'created_at' => $review->created_at?->toIso8601ZuluString('millisecond'),
            ]);

        return response()->json(['reviews' => $reviews]);
    }

    // фильмы вместе со страной, жанрами, средней оценкой и числом отзывов
    private function query()
    {
        return Film::query()
            ->with(['country', 'categories' => fn ($query) => $query->orderBy('categories.id')])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews' => fn ($query) => $query->where('is_approved', 1)]);
    }

    private function format(Film $film): array
    {
        return [
            'id' => $film->id,
            'name' => $film->name,
            'duration' => (int) $film->duration,
            'year_of_issue' => (int) $film->year_of_issue,
            'age' => (int) $film->age,
            'link_img' => $film->link_img,
            'link_kinopoisk' => $film->link_kinopoisk,
            'link_video' => $film->link_video,
            'created_at' => $film->created_at?->toIso8601ZuluString('millisecond'),
            'country' => [
                'id' => $film->country->id,
                'name' => $film->country->name,
            ],
            'categories' => $film->categories->map(fn ($category) => [
                'id' => $category->id,
                'name' => $category->name,
            ]),
            'ratingAvg' => round((float) $film->ratings_avg_ball, 1),
            'reviewCount' => $film->reviews_count,
        ];
    }
}