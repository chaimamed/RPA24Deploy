<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $userId = $request->user()->id;

        $data = $request->validate([
            'first_name'   => ['required','string','max:100'],
            'last_name'    => ['required','string','max:100'],
            'username'     => ['required','string','max:100','unique:users,username,'.$userId],
            'email'        => ['required','email','max:255','unique:users,email,'.$userId],
            'phone'        => ['nullable','string','max:50'],
            'date_of_birth'=> ['nullable','date'],
            'occupation'   => ['nullable','string','max:150'],
            'society'      => ['nullable','string','max:150'],
        ]);

        $request->user()->update($data);

        \log_event('profile.update', ['user_id' => $userId]);

        // Send notification email using your NotificationMail mailable
        try {
            \Mail::to($request->user())->send(
                new \App\Mail\NotificationMail(
                    subject: 'Your profile was updated',
                    title: 'Profile updated',
                    lines: [
                        'This is a confirmation that your profile information has been updated.',
                        'If this wasn’t you, please contact support immediately.'
                    ],
                    actionText: 'Go to Dashboard',
                    actionUrl: route('dashboard')
                )
            );
        } catch (\Throwable $e) {
            // Don’t break UX if mail fails; just log it.
            \Log::warning('Profile update email failed', ['user_id' => $userId, 'error' => $e->getMessage()]);
        }

        return redirect()->route('dashboard')->with('success', 'Profile updated.');
    }
}
