<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserRatingController extends Controller
{
    public function index(Request $request, User $user): JsonResponse
    {
        abort_if($request->user()->id !== $user->id, 403, 'Forbidden');

        $ratings = $user->ratings()
            ->with(['film' => fn ($query) => $query->withTrashed()])
            ->orderBy('id')
            ->get()
            ->map(fn (Rating $rating) => $this->format($rating));

        return response()->json(['ratings' => $ratings]);
    }

    public function store(Request $request, User $user): JsonResponse
    {
        abort_if($request->user()->id !== $user->id, 403, 'Forbidden');

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        if ($user->ratings()->where('film_id', $data['film_id'])->exists()) {
            // статус 401 задан в спецификации
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist',
            ], 401);
        }

        $rating = $user->ratings()->create($data);

        return response()->json($this->format($rating), 201);
    }

    public function destroy(Request $request, User $user, int $id): Response|JsonResponse
    {
        abort_if($request->user()->id !== $user->id, 403, 'Forbidden');

        $rating = $user->ratings()->find($id);

        if (! $rating) {
            return response()->json(['message' => 'Rating not found'], 404);
        }

        $rating->delete();

        return response()->noContent();
    }

    private function format(Rating $rating): array
    {
        return [
            'id' => $rating->id,
            'film' => [
                'id' => $rating->film->id,
                'name' => $rating->film->name,
            ],
            'score' => (int) $rating->ball,
            'created_at' => $rating->created_at?->toIso8601ZuluString('millisecond'),
        ];
    }
}