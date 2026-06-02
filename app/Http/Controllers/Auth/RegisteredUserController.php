<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([

            'role' => ['required'],

            'email' => ['required', 'email', 'unique:users'],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults()
            ],

            // trabajador
            'name' => ['nullable', 'string', 'max:255'],
            'ci' => ['nullable', 'string', 'max:50'],
            'telefono' => ['nullable', 'string', 'max:50'],

            // empresa
            'company_name' => ['nullable', 'string', 'max:255'],
            'nit' => ['nullable', 'string', 'max:100'],
            'sector' => ['nullable', 'string', 'max:255'],
        ]);

        $role = $request->role;

        $user = User::create([

            'name' => $role === 'empresa'
                ? $request->company_name
                : $request->name,

            'email' => $request->email,

            'password' => Hash::make($request->password),

            'role' => $role,

            // trabajador
            'ci' => $request->ci,
            'telefono' => $request->telefono,

            // empresa
            'company_name' => $request->company_name,
            'nit' => $request->nit,
            'sector' => $request->sector,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // REDIRECCIONES
        if ($user->role === 'empresa') {

            return redirect()->route('job-posts.create');

        } else {

            return redirect()->route('job-posts.index');
        }
    }
}