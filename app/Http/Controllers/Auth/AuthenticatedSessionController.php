<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // 👨‍🍳 REDIRECCIÓN POR ROLES (ZAMPA)
        $user = Auth::user();

        // 1. Si es Cocinero, va directo a su panel de pedidos
        if ($user->role === 'cocinero') {
            return redirect()->route('cocina.index');
        }

        // 2. Si es Administrador, va a su dashboard general
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // 3. Si es cliente o cualquier otro, va al menú
        return redirect()->intended(route('menu', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}