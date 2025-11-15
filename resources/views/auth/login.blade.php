@extends('layouts.guest')
@section('title','Login')

@section('content')
<form method="POST" action="{{ route('login') }}" class="grid gap-5">
    @csrf

    <div>
        <h2 class="text-xl font-semibold text-slate-900">Sign in</h2>
        <p class="mt-1 text-sm text-slate-600">Access your dashboard and manage licenses.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div>
        <label class="label">Email</label>
        <div class="relative">
            <input name="email" type="email" value="{{ old('email') }}" required class="input pr-10" placeholder="you@company.com">
            <svg class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M4 8l8 5 8-5M4 8v8l8 5 8-5V8l-8-5-8 5z"/></svg>
        </div>
    </div>

    <div>
        <label class="label">Password</label>
        <div class="relative">
            <input id="password" name="password" type="password" required class="input pr-10" placeholder="••••••••">
            <button type="button"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500"
                    aria-label="Show password"
                    onclick="const i=document.getElementById('password');if(i){i.type=i.type==='password'?'text':'password';}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3" stroke-width="1.6"/></svg>
            </button>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            Remember me
        </label>
        <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-700 hover:underline">Forgot password?</a>
    </div>

    <button class="btn btn-dark w-full justify-center">Log in</button>

    <p class="text-center text-sm text-slate-600">
        Don’t have an account?
        <a href="{{ route('register') }}" class="font-medium text-blue-700 hover:underline">Create one</a>
    </p>
</form>

@if (session('blocked_popup'))
  <div id="blocked-modal" class="modal">
    <div class="modal-backdrop" data-close></div>
    <div class="modal-card">
      <div class="modal-head">
        <h3 class="font-semibold text-slate-900">Access blocked</h3>
        <button type="button" class="modal-x" data-close>&times;</button>
      </div>
      <div class="modal-body text-sm text-slate-700">
        {{ session('blocked_popup') }}
      </div>
      <div class="modal-foot">
        <a href="mailto:admin@example.com" class="btn btn-outline text-sm">Contact admins</a>
        <button type="button" class="btn btn-primary text-sm" data-close>OK</button>
      </div>
    </div>
  </div>
  <script>
    (function(){
      const modal=document.getElementById('blocked-modal');
      const close=()=>modal?.classList.add('hidden');
      document.addEventListener('click',e=>{ if(e.target.matches('[data-close]')||e.target===modal) close(); });
      modal?.classList.remove('hidden');
    })();
  </script>
@endif
@endsection
