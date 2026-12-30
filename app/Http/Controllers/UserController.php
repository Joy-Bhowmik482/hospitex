<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');
        $status = in_array($status, ['all', 'active', 'inactive'], true) ? $status : 'all';
        $sort = $request->query('sort', 'created');
        $sortColumns = [
            'created' => 'id',
            'name' => 'name',
            'email' => 'email',
            'last_login' => 'last_login_at',
        ];
        $sortColumn = $sortColumns[$sort] ?? $sortColumns['created'];
        $sort = array_key_exists($sort, $sortColumns) ? $sort : 'created';
        $direction = strtolower((string) $request->query('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = User::with('roles');
        if ($search !== '') {
            $query->where(function ($users) use ($search): void {
                $users->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        if ($status !== 'all') {
            $query->where('is_active', $status === 'active');
        }

        $users = $query->orderBy($sortColumn, $direction)
            ->orderBy('id')
            ->paginate($this->perPage($request))
            ->withQueryString();
        $stats = User::query()
            ->selectRaw(
                'COUNT(*) as total, SUM(CASE WHEN is_active = ? THEN 1 ELSE 0 END) as active, SUM(CASE WHEN is_active = ? THEN 1 ELSE 0 END) as inactive',
                [true, false]
            )
            ->first();

        return view('users.index', compact('users', 'search', 'status', 'sort', 'direction', 'stats'));
    }

    public function create()
    {
        $roles = Role::where('slug', '!=', 'pending')->orderBy('name')->get();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'string', 'confirmed', Password::min(12)->mixedCase()->letters()->numbers()->symbols()],
            'is_active' => 'nullable|boolean',
            'role_ids' => 'nullable|array',
            'role_ids.*' => 'distinct|exists:roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->filled('role_ids')) {
            $this->syncRoles($user, $request->input('role_ids'));
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->load('roles');
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::where('slug', '!=', 'pending')->orderBy('name')->get();
        $user->load('roles');
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => ['nullable', 'string', 'confirmed', Password::min(12)->mixedCase()->letters()->numbers()->symbols()],
            'is_active' => 'nullable|boolean',
            'role_ids' => 'nullable|array',
            'role_ids.*' => 'distinct|exists:roles,id',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $this->syncRoles($user, $request->input('role_ids') ?? []);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    private function syncRoles(User $user, array $roleIds): void
    {
        $roles = Role::whereIn('id', $roleIds)->get(['id', 'slug']);

        if ($roles->contains(fn (Role $role): bool => $role->slug !== 'pending')) {
            $roles = $roles->reject(fn (Role $role): bool => $role->slug === 'pending');
        }

        $user->roles()->sync($roles->modelKeys());
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
