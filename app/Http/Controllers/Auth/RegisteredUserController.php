<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required','string','max:100'],
            'last_name'  => ['required','string','max:100'],
            'username'   => ['required','string','max:100','alpha_dash','unique:users,username'],
            'email'      => ['required','string','lowercase','email','max:255','unique:'.User::class],
            // Accept either +213XXXXXXXXX or 0(5|6|7)XXXXXXXX
            'phone'      => ['required','regex:/^(\+213\d{9}|0(5|6|7)\d{8})$/'],
            'date_of_birth' => ['nullable','date'],
            'occupation'    => ['nullable','string','max:150'],
            'society'       => ['nullable','string','max:150'],
            'password'   => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'username'   => $validated['username'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'],
            'password'   => Hash::make($validated['password']),
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'occupation'    => $validated['occupation'] ?? null,
            'society'       => $validated['society'] ?? null,
            'role'       => 'user',
        ]);
        
        log_event('user.register', ['user_id' => $user->id, 'email' => $user->email]);
        event(new Registered($user)); // sends verification email

        Auth::login($user); // Breeze will redirect to email verification notice if not verified
        return redirect(route('dashboard', absolute: false));
    }
}
