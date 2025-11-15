@extends('layouts.guest')
@section('title','Verify Email')
@section('content')
<div class="grid gap-4">
    <h1 class="text-xl font-semibold">Verify your email</h1>
    <p class="text-sm text-gray-600">A verification link has been sent to your email address.</p>
    @if (session('status') == 'verification-link-sent')
        <div class="text-sm text-green-700 bg-green-50 rounded p-2">
            A new verification link has been sent.
        </div>
    @endif
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="w-full bg-gray-900 text-white rounded py-2">Resend Verification Email</button>
    </form>
    <form method="POST" action="{{ route('logout') }}" class="mt-2">
        @csrf
        <button class="w-full border rounded py-2">Log out</button>
    </form>
</div>
@endsection