@extends('layouts.guest')
@section('title','Reset Password')
@section('content')
<form method="POST" action="{{ route('password.update') }}" class="grid gap-4">
    @csrf
    <input type="hidden" name="token" value="{{ request('token') }}">
    <h1 class="text-xl font-semibold">Reset password</h1>
    <div>
        <label class="block text-sm mb-1">Email</label>
        <input name="email" type="email" value="{{ old('email', request('email')) }}" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">New password</label>
        <input name="password" type="password" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Confirm password</label>
        <input name="password_confirmation" type="password" required class="w-full border rounded px-3 py-2">
    </div>
    <button class="w-full bg-gray-900 text-white rounded py-2">Update password</button>
</form>
@endsection