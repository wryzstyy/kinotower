<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'active');

        $users = User::with('gender')
            ->when($status === 'deleted', fn ($query) => $query->onlyTrashed())
            ->when($status === 'all', fn ($query) => $query->withTrashed())
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'status'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete(); // мягкое удаление

        return back()->with('success', 'Пользователь удалён.');
    }

    public function restore(User $user): RedirectResponse
    {
        $user->restore();

        return back()->with('success', 'Пользователь восстановлен.');
    }
}