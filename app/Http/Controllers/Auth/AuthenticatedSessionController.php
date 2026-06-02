<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Mostrar login
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Procesar login
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([

            'email' => ['required', 'email'],
            'password' => ['required'],

        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // SI ES EMPRESA
            if ($user->role === 'empresa') {

                return redirect()->route('job-posts.create');

            }

            // SI ES TRABAJADOR
            return redirect()->route('job-posts.index');
        }

        return back()->withErrors([

            'email' => 'Credenciales incorrectas',

        ])->onlyInput('email');
    }

    /**
     * Logout
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}