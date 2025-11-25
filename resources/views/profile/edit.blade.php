@extends('layouts.app')
@section('title','Edit profile')
@section('header','Edit your profile')
@section('subheader','Keep your account information up to date')

@section('content')
<div class="max-w-7xl mx-auto">

  {{-- Validation errors --}}
  @if ($errors->any())
    <div class="mb-4 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50/80 px-4 py-3 text-sm text-red-700">
      <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M12 9v4m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z"/></svg>
      <div>
        <div class="font-medium">Please fix the following:</div>
        <ul class="ml-5 list-disc">
          @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
      </div>
    </div>
  @endif

  <div class="card card-soft p-5">
    <div class="flex items-center justify-between">
      <h2 class="text-lg font-semibold">Profile information</h2>
      <span class="chip">Account</span>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" class="mt-4">
      @csrf

      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label class="label text-xs">First name <span class="text-red-600">*</span></label>
          <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="input w-full" required>
        </div>

        <div>
          <label class="label text-xs">Last name <span class="text-red-600">*</span></label>
          <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="input w-full" required>
        </div>

        <div>
          <label class="label text-xs">Username <span class="text-red-600">*</span></label>
          <input type="text" name="username" value="{{ old('username', $user->username) }}" class="input w-full" required>
        </div>

        <div>
          <label class="label text-xs">Email <span class="text-red-600">*</span></label>
          <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input w-full" required>
        </div>

        <div>
          <label class="label text-xs">Phone <span class="text-slate-400">(Optional)</span></label>
          <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input w-full">
        </div>

        <div>
          <label class="label text-xs">Date of birth <span class="text-slate-400">(Optional)</span></label>
          <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}" class="input w-full">
        </div>

        <div>
          <label class="label text-xs">Occupation <span class="text-slate-400">(Optional)</span></label>
          <input type="text" name="occupation" value="{{ old('occupation', $user->occupation) }}" class="input w-full">
        </div>

        <div>
          <label class="label text-xs">Society / Company <span class="text-slate-400">(Optional)</span></label>
          <input type="text" name="society" value="{{ old('society', $user->society) }}" class="input w-full">
        </div>
      </div>

      {{-- Password change section --}}
      <div class="mt-6 border-t pt-6">
        <h3 class="text-sm font-semibold">Change password</h3>
        <p class="mt-1 text-xs text-slate-600">Leave these fields empty if you don't want to change your password.</p>

        <div class="mt-3 grid gap-4 sm:grid-cols-2">
          <div>
            <label class="label text-xs">Current password</label>
            <input type="password" name="current_password" class="input w-full" autocomplete="current-password" >
          </div>

          <div>
            <label class="label text-xs">New password</label>
            <input type="password" name="password" class="input w-full" autocomplete="new-password" >
          </div>

          <div>
            <label class="label text-xs">Confirm new password</label>
            <input type="password" name="password_confirmation" class="input w-full" autocomplete="new-password" >
          </div>

          <div class="text-xs text-slate-500 self-center">
            Password must be at least 8 characters. Your current password is required to change it.
          </div>
        </div>
      </div>

      <div class="mt-5 flex items-center justify-end gap-2">
        <a href="{{ route('dashboard') }}" class="btn btn-outline">Cancel</a>
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>
@endsection
