@extends('layouts.guest')
@section('title','Forgot Password')
@section('content')
<form method="POST" action="{{ route('password.email') }}" class="grid gap-4">
    @csrf
    <h1 class="text-xl font-semibold">Forgot password</h1>
    <p class="text-sm text-gray-600">We’ll email you a reset link.</p>
    <div>
        <label class="block text-sm mb-1">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
    </div>
    <button class="w-full bg-gray-900 text-white rounded py-2">Send reset link</button>
</form>
@endsection