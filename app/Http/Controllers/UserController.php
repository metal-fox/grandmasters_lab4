<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * Список всех пользователей.
     */
    public function index()
    {
        $users = User::withCount('grandmasters')->orderBy('id')->get();

        return view('users.index', compact('users'));
    }

    /**
     * Гроссмейстеры одного пользователя: /users/{username}
     */
    public function show(User $user)
    {
        $grandmasters = $user->grandmasters()->with('user')->orderBy('id')->get();

        // Удалённые объекты видит сам пользователь и администратор
        $trashed = Gate::allows('view-trashed', $user)
            ? $user->grandmasters()->onlyTrashed()->with('user')->latest('deleted_at')->get()
            : collect();

        // Соседние пользователи для навигации «предыдущий / следующий»
        $previous = User::where('id', '<', $user->id)->orderByDesc('id')->first();
        $next = User::where('id', '>', $user->id)->orderBy('id')->first();

        return view('users.show', compact('user', 'grandmasters', 'trashed', 'previous', 'next'));
    }
}
