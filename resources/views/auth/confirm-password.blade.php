@extends('layouts.guest')
@section('title','Confirm Password')
@section('content')
<form method="POST" action="{{ route('password.confirm') }}" class="grid gap-4">
    @csrf
    <h1 class="text-xl font-semibold">Confirm password</h1>
    <p class="text-sm text-gray-600">Please confirm your password to continue.</p>
    <div>
        <label class="block text-sm mb-1">Password</label>
        <input name="password" type="password" required class="w-full border rounded px-3 py-2">
    </div>
    <button class="w-full bg-gray-900 text-white rounded py-2">Confirm</button>
</form>
@endsection