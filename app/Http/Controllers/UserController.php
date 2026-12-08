<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Пользователи кинотеатра: список, удаление и восстановление.
 */
class UserController extends Controller
{
    /**
     * Список пользователей.
     * ?status=active (по умолчанию) | trashed (удалённые) | all (все)
     */
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), ['active', 'trashed', 'all'], true)
            ? $request->query('status')
            : 'active';

        $users = User::with('gender')
            ->withCount(['reviews', 'ratings'])
            ->when($status === 'trashed', fn ($q) => $q->onlyTrashed())
            ->when($status === 'all', fn ($q) => $q->withTrashed())
            ->when($request->query('search'), fn ($q, $s) => $q->where(
                fn ($w) => $w->where('fio', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")
            ))
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'active' => User::count(),
            'trashed' => User::onlyTrashed()->count(),
            'all' => User::withTrashed()->count(),
        ];

        return view('admin.users.index', compact('users', 'status', 'counts'));
    }

    /** Удаление пользователя (мягкое) */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return back()->with('success', "Пользователь «{$user->fio}» удалён. Его можно восстановить на вкладке «Удалённые».");
    }

    /** Восстановление удалённого пользователя */
    public function restore(int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return back()->with('success', "Пользователь «{$user->fio}» восстановлен.");
    }
}
