<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', User::class);

        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);
        abort_if($user->is($request->user()), 403, 'Vous ne pouvez pas modifier votre propre rôle.');

        $data = $request->validate([
            'role' => ['required', Rule::enum(Role::class)],
        ]);

        // "role" n'est pas dans $fillable : on l'affecte explicitement
        $user->role = Role::from($data['role']);
        $user->save();

        return back()->with('success', "Rôle de {$user->name} mis à jour.");
    }

    public function destroy(Request $request, User $user)
    {
        Gate::authorize('delete', $user);
        abort_if($user->is($request->user()), 403, 'Vous ne pouvez pas supprimer votre propre compte.');

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé.');
    }
}
