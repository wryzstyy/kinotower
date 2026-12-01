<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserReviewController extends Controller
{
    public function index(Request $request, User $user): JsonResponse
    {
        abort_if($request->user()->id !== $user->id, 403, 'Forbidden');

        $reviews = $user->reviews()
            ->with(['film' => fn ($query) => $query->withTrashed()])
            ->orderBy('id')
            ->get()
            ->map(fn (Review $review) => $this->format($review));

        return response()->json(['reviews' => $reviews]);
    }

    public function store(Request $request, User $user): JsonResponse
    {
        abort_if($request->user()->id !== $user->id, 403, 'Forbidden');

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'message' => ['required', 'string', 'min:4', 'max:1024'],
        ]);

        // новый отзыв ждёт одобрения администратора
        $review = $user->reviews()->create($data + ['is_approved' => 0]);

        return response()->json($this->format($review), 201);
    }

    public function destroy(Request $request, User $user, int $id): Response|JsonResponse
    {
        abort_if($request->user()->id !== $user->id, 403, 'Forbidden');

        $review = $user->reviews()->find($id);

        if (! $review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->noContent();
    }

    private function format(Review $review): array
    {
        return [
            'id' => $review->id,
            'film' => [
                'id' => $review->film->id,
                'name' => $review->film->name,
            ],
            'message' => $review->message,
            'is_approved' => (int) $review->is_approved,
            'created_at' => $review->created_at?->toIso8601ZuluString('millisecond'),
        ];
    }
}