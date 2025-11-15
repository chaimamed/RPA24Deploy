@extends('layouts.app')
@section('title','Home')

@section('content')
<!-- Hero -->
<section class="relative overflow-hidden rounded-2xl bg-gradient-to-b from-[#0B0F19] via-black to-[#0B0F19] text-white">
    <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-blue-600/20 blur-3xl"></div>
    <div class="absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-blue-500/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-6 py-20">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs uppercase tracking-wider text-blue-300">
                Engineering · Productivity
            </span>
            <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">
                Software that makes civil engineering work effortless
            </h1>
            <p class="mt-4 max-w-2xl text-base/7 text-gray-300">
                We build focused tools that reduce manual work and help teams deliver faster with confidence.
                Meet <span class="font-semibold text-blue-300">Integrator</span> and <span class="font-semibold text-blue-300">Analyzer</span>.
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#products"
                   class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-medium text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-500">
                    Explore Products
                </a>
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-medium text-white/90 transition hover:bg-white/10">
                    View Dashboard
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Quick value props -->
<section class="mx-auto mt-10 max-w-7xl px-6">
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-gray-200/60 bg-white p-5 shadow-sm">
            <div class="mb-2 inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50">
                <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M3 12h18M12 3v18"/></svg>
            </div>
            <h3 class="text-sm font-semibold text-gray-900">Built for Civil Engineers</h3>
            <p class="mt-1 text-sm text-gray-600">Domain-first workflows that match real project needs.</p>
        </div>
        <div class="rounded-2xl border border-gray-200/60 bg-white p-5 shadow-sm">
            <div class="mb-2 inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50">
                <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M20 7l-8 10L4 12"/></svg>
            </div>
            <h3 class="text-sm font-semibold text-gray-900">Accurate & Reliable</h3>
            <p class="mt-1 text-sm text-gray-600">Consistent outputs you can trust on site and in reports.</p>
        </div>
        <div class="rounded-2xl border border-gray-200/60 bg-white p-5 shadow-sm">
            <div class="mb-2 inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50">
                <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M3 12l2-2 4 4L21 4"/></svg>
            </div>
            <h3 class="text-sm font-semibold text-gray-900">Simple by Design</h3>
            <p class="mt-1 text-sm text-gray-600">Clean interface. Minimal clicks. Maximum clarity.</p>
        </div>
    </div>
</section>

<!-- Products -->
<section id="products" class="mx-auto mt-14 max-w-7xl px-6">
    <div class="mb-6 flex items-end justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">Products</h2>
            <p class="mt-1 text-sm text-gray-600">Two focused apps. One unified experience.</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Integrator (updated text) -->
        <article class="group relative overflow-hidden rounded-2xl border border-gray-200/60 bg-white p-6 shadow-sm transition hover:shadow-md">
            <div class="absolute right-0 top-0 h-24 w-24 -translate-y-8 translate-x-8 rounded-full bg-blue-500/10 blur-2xl transition group-hover:bg-blue-500/20"></div>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-900">Integrator</h3>
                    <p class="mt-1 text-sm text-gray-600 max-w-prose">
                        Seamlessly manage seismic analysis, load combinations, and structural calculations.
                        Connect directly with Robot Structural Analysis for instant data transfer and validation.
                    </p>
                </div>
            </div>
            <ul class="mt-5 grid gap-3 text-sm text-gray-700 sm:grid-cols-2">
                <li class="flex items-start gap-2"><span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-600"></span> Spectrum generation &amp; load combinations</li>
                <li class="flex items-start gap-2"><span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-600"></span> Robot Structural Analysis integration</li>
                <li class="flex items-start gap-2"><span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-600"></span> Real-time validation &amp; error checking</li>
                <li class="flex items-start gap-2"><span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-600"></span> Offline mode with secure activation</li>
            </ul>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-500">
                    Try Integrator
                </a>
                <a href="#contact" class="inline-flex items-center rounded-xl border border-gray-200 px-4 py-2 text-sm font-medium text-gray-800 transition hover:bg-gray-50">
                    Request a demo
                </a>
            </div>
        </article>

        <!-- Analyzer (unchanged) -->
        <article class="group relative overflow-hidden rounded-2xl border border-gray-200/60 bg-white p-6 shadow-sm transition hover:shadow-md">
            <div class="absolute right-0 top-0 h-24 w-24 -translate-y-8 translate-x-8 rounded-full bg-blue-500/10 blur-2xl transition group-hover:bg-blue-500/20"></div>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-900">Analyzer</h3>
                    <p class="mt-1 text-sm text-gray-600 max-w-prose">
                        Rapid model checks and result exploration. Import, slice, and stress-test datasets,
                        then surface the insights that matter for design decisions and reviews.
                    </p>
                </div>
            </div>
            <ul class="mt-5 grid gap-3 text-sm text-gray-700 sm:grid-cols-2">
                <li class="flex items-start gap-2"><span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-600"></span> Fast import &amp; smart preprocessing</li>
                <li class="flex items-start gap-2"><span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-600"></span> Visual diagnostics &amp; charting</li>
                <li class="flex items-start gap-2"><span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-600"></span> Scenario comparisons in one click</li>
                <li class="flex items-start gap-2"><span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-600"></span> Export to reports &amp; drawings</li>
            </ul>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="#contact" class="inline-flex items-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-500">
                    Join the beta
                </a>
                <a href="#contact" class="inline-flex items-center rounded-xl border border-gray-200 px-4 py-2 text-sm font-medium text-gray-800 transition hover:bg-gray-50">
                    Talk to us
                </a>
            </div>
        </article>
    </div>
</section>

<!-- CTA -->
<section class="mx-auto my-14 max-w-7xl px-6">
    <div class="overflow-hidden rounded-2xl border border-gray-200/60 bg-gradient-to-br from-white to-gray-50 p-8 shadow-sm">
        <div class="flex flex-col items-start gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-xl font-semibold text-gray-900">Get started in minutes</h3>
                <p class="mt-1 text-sm text-gray-600">Create an account to access your dashboard and manage licenses.</p>
            </div>
            @guest
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-blue-500">
                        Create account
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-medium text-gray-800 transition hover:bg-gray-50">
                        Login
                    </a>
                </div>
            @endguest
        </div>
    </div>
</section>
@endsection
