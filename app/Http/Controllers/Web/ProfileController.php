<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $userId = $user->id;

        // Base validation for profile fields
        $baseRules = [
            'first_name'    => ['required','string','max:100'],
            'last_name'     => ['required','string','max:100'],
            'username'      => ['required','string','max:100','unique:users,username,'.$userId],
            'email'         => ['required','email','max:255','unique:users,email,'.$userId],
            'phone'         => ['nullable','string','max:50'],
            'date_of_birth' => ['nullable','date'],
            'occupation'    => ['nullable','string','max:150'],
            'society'       => ['nullable','string','max:150'],
        ];

        $validator = Validator::make($request->all(), $baseRules);

        // If user submitted a new password (non-empty), validate password-specific rules
        $password = $request->input('password');
        $passwordConfirmation = $request->input('password_confirmation');
        $currentPassword = $request->input('current_password');

        $changingPassword = !empty($password) || !empty($passwordConfirmation) || !empty($currentPassword);

        if ($changingPassword) {
            $validator->after(function ($v) use ($request, $user, $password, $passwordConfirmation, $currentPassword) {
                // 1) Check password length & confirmation
                if (empty($password) || strlen($password) < 8) {
                    $v->errors()->add('password', 'New password must be at least 8 characters.');
                }
                if ($password !== $passwordConfirmation) {
                    $v->errors()->add('password_confirmation', 'Password confirmation does not match.');
                }

                // 2) Require current password and verify it
                if (empty($currentPassword)) {
                    $v->errors()->add('current_password', 'Current password is required to change your password.');
                } else {
                    if (!\Hash::check($currentPassword, $user->password)) {
                        $v->errors()->add('current_password', 'Current password is incorrect.');
                    }
                }

                // 3) Prevent using same password
                if (!empty($password) && \Hash::check($password, $user->password)) {
                    $v->errors()->add('password', 'New password cannot be the same as your current password.');
                }
            });
        }

        // Run validation
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Update profile fields (exclude password fields)
        $validated = $validator->validated();
        $profileData = Arr::only($validated, [
            'first_name','last_name','username','email','phone','date_of_birth','occupation','society'
        ]);
        $user->update($profileData);

        // If password change requested and validated — hash & save it
        if ($changingPassword && !empty($password)) {
            $user->update(['password' => Hash::make($password)]);
            // Optional: record that password changed (audit) or send separate email if you like
        }

        \log_event('profile.update', ['user_id' => $userId]);

        // Send notification email (existing behavior)
        try {
            \Mail::to($user)->send(
                new \App\Mail\NotificationMail(
                    subject: 'Your profile was updated',
                    title: 'Profile updated',
                    lines: [
                        'This is a confirmation that your profile information has been updated.',
                        $changingPassword ? 'Your password was changed.' : null,
                        'If this wasn’t you, please contact support immediately.'
                    ],
                    actionText: 'Go to Dashboard',
                    actionUrl: route('dashboard')
                )
            );
        } catch (\Throwable $e) {
            \Log::warning('Profile update email failed', ['user_id' => $userId, 'error' => $e->getMessage()]);
        }

        return redirect()->route('dashboard')->with('success', 'Profile updated.');
    }
}
