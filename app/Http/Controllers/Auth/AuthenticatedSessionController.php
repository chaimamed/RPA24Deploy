<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;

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
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required','string','email'],
            'password' => ['required','string'],
        ]);

        // Check block status BEFORE attempting login
        $user = User::where('email', strtolower($credentials['email']))->first();
        if ($user && ($user->status ?? 'active') === 'blocked') {
            // Flash a flag so we can show a popup on the login page
            return back()
                ->withInput($request->only('email'))
                ->with('blocked_popup', 'Your account has been blocked. If you think this is a mistake, please contact the admins.');
        }

        // Proceed with normal attempt
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'The provided credentials do not match our records.'])
                        ->onlyInput('email');
        }

        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        if ($user = $request->user()) {
            \log_event('auth.logout', ['user_id' => $user->id, 'email' => $user->email]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
