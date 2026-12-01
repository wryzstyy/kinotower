<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function show(User $user): JsonResponse
    {
        $user->load('gender')->loadCount(['reviews', 'ratings']);

        return response()->json([
            'id' => $user->id,
            'fio' => $user->fio,
            'email' => $user->email,
            'birthday' => $user->birthday?->format('Y-m-d'),
            'gender' => [
                'id' => $user->gender->id,
                'name' => $user->gender->name,
            ],
            'reviewCount' => $user->reviews_count,
            'ratingCount' => $user->ratings_count,
        ]);
    }

    // пользователь изменяет только свои данные
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => [
                'required', 'string', 'email', 'min:4', 'max:50',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', 'exists:genders,id'],
        ]);

        $user->update($data);

        return response()->json(['status' => 'success']);
    }

    // пользователь удаляет свой аккаунт
    public function destroy(Request $request): Response
    {
        $user = $request->user();

        $user->tokens()->delete();
        $user->delete(); // мягкое удаление

        return response()->noContent();
    }
}