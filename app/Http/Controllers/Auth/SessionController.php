<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', Password::default()]
        ]);

        if (Auth::attempt($validated)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'You are now logged in');
        }

        return back()->withErrors([
            'error' => 'The provided credentials do not match our records.'
        ]);
    }

    public function destroy()
    {
        Auth::logout();

        return redirect('/')->with('success', 'You are now logged out');
    }
}
