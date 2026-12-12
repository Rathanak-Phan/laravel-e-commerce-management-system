<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Login page. */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /** Registration page. */
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /** Forgot-password page. */
    public function showForgotPasswordForm(): View
    {
        return view('auth.forgot-password');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Authenticate the user. */
    public function login(Request $request): RedirectResponse {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|string'
        ]);

        if (!Auth::attempt($validated)) {
            return back()->withErrors('Invalid email or password');
        }

        $request->session()->regenerate();

        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('shop.index');
    }

    /** Create a new customer account. */
    public function register(Request $request): RedirectResponse {
        $validate = $request->validate([
            'name' => 'required|string|max:60',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = User::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password'])
        ]);

        Auth::login($user);

        $request->session()->regenerate();
        return redirect()->route('shop.index');
    }

    /** Log the user out. */
    public function logout(): RedirectResponse
    {
        // TODO: Auth::logout(), invalidate session.
        Auth::logout();

        return redirect()->route('login');
    }

    /** Email a password reset link. */
    public function sendResetLink(): RedirectResponse
    {
        // TODO: send password reset email.
        return back();
    }
}
