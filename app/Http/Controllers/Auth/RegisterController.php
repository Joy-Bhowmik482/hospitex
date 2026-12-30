<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        DB::transaction(function () use ($validated): void {
            $dashboardPermission = Permission::firstOrCreate(
                ['slug' => 'view-dashboard'],
                ['name' => 'View Dashboard', 'module' => 'dashboard']
            );
            $registeredRole = Role::firstOrCreate(
                ['slug' => 'registered-user'],
                ['name' => 'Registered User']
            );
            $registeredRole->permissions()->syncWithoutDetaching([$dashboardPermission->id]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ]);
            $user->roles()->attach($registeredRole);
        });

        return redirect()->route('login')->with('success', 'Account created. You can sign in now.');
    }
}
