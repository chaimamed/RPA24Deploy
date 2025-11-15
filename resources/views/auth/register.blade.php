@extends('layouts.guest')
@section('title','Register')

@section('content')
<form method="POST" action="{{ route('register') }}" class="grid gap-5">
    @csrf

    <div>
        <h2 class="text-xl font-semibold text-slate-900">Create account</h2>
        <p class="mt-1 text-sm text-slate-600">One login for the whole suite.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="label">First Name</label>
            <input name="first_name" value="{{ old('first_name') }}" required class="input" placeholder="Jane">
        </div>
        <div>
            <label class="label">Last Name</label>
            <input name="last_name" value="{{ old('last_name') }}" required class="input" placeholder="Doe">
        </div>
        <div>
            <label class="label">Username</label>
            <input name="username" value="{{ old('username') }}" required class="input" placeholder="jane.doe">
        </div>
        <div>
            <label class="label">Date of Birth</label>
            <input name="date_of_birth" type="date" class="input" value="{{ old('date_of_birth') }}">
        </div>
        <div>
            <label class="label">Occupation</label>
            <input name="occupation" class="input" value="{{ old('occupation') }}" placeholder="Civil Engineer">
        </div>
        <div>
            <label class="label">Society / Company</label>
            <input name="society" class="input" value="{{ old('society') }}" placeholder="Company name">
        </div>
        <div>
            <label class="label">Phone Number</label>
            <input name="phone" class="input" value="{{ old('phone') }}" placeholder="+213 …">
        </div>
        <div>
            <label class="label">Email</label>
            <input name="email" type="email" value="{{ old('email') }}" required class="input" placeholder="you@company.com">
        </div>
        <div>
            <label class="label">Password</label>
            <input id="reg_password" name="password" type="password" required class="input" placeholder="••••••••">
        </div>
        <div>
            <label class="label">Confirm Password</label>
            <input name="password_confirmation" type="password" required class="input" placeholder="••••••••">
        </div>
    </div>

    <button class="btn btn-dark w-full justify-center">Register</button>

    <p class="mt-3 text-center text-sm text-slate-600">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-blue-700 hover:underline">Sign in</a>
    </p>
</form>
@endsection
