<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $currentUser = $this->authorizeUserManagement($request);

        $query = User::query()->orderBy('name');

        if ($currentUser->isSuperAdmin()) {
            $query->where('role', 'elettricista');
        } else {
            $query->where('role', 'condominio');
        }

        $users = $query->get();

        return view('users.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $currentUser = $this->authorizeUserManagement($request);

        $allowedRole = $currentUser->isSuperAdmin() ? 'elettricista' : 'condominio';

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'studio_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $allowedRole,
            'studio_name' => $data['studio_name'] ?? null,
            'phone' => $data['phone'] ?? null,
        ]);

        return redirect()->route('users.index')->with('status', 'Utente creato con successo.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $currentUser = $this->authorizeUserManagement($request);

        if ($user->isSuperAdmin()) {
            return back()->withErrors(['user' => 'Non puoi modificare l\'utente admin_modifica.']);
        }

        $allowedRole = $currentUser->isSuperAdmin() ? 'elettricista' : 'condominio';
        if ($user->role !== $allowedRole) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'studio_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $allowedRole,
            'studio_name' => $data['studio_name'] ?? null,
            'phone' => $data['phone'] ?? null,
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return redirect()->route('users.index')->with('status', 'Utente aggiornato con successo.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $currentUser = $this->authorizeUserManagement($request);

        if ($user->isSuperAdmin()) {
            return back()->withErrors(['user' => 'Non puoi eliminare admin_modifica.']);
        }

        if ($user->id === $currentUser->id) {
            return back()->withErrors(['user' => 'Non puoi eliminare il tuo utente corrente.']);
        }

        $allowedRole = $currentUser->isSuperAdmin() ? 'elettricista' : 'condominio';
        if ($user->role !== $allowedRole) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'Utente eliminato con successo.');
    }

    private function authorizeUserManagement(Request $request): User
    {
        $currentUser = $request->user();

        if (!$currentUser || (!$currentUser->isSuperAdmin() && !$currentUser->isElectrician())) {
            abort(403);
        }

        return $currentUser;
    }
}
