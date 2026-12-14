<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // MOSTRA LA PAGINA DI LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // EFFETTUA IL LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email|max:254',
            'password' => 'required|string|max:1024',
        ]);

        $credentials['is_admin'] = true;

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email o password non valide.',
        ])->onlyInput('email');
    }

    // EFFETTUA IL LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}