<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css','resources/js/app.js'])

    <!-- minimal shared styles so buttons & inputs render on guest pages too -->
    <style>
        :root{
            --brand-blue:#2563eb; /* blue-600 */
            --brand-blue-500:#3b82f6;
            --brand-black:#0B0F19;
            --ink:#0f172a;
            --ring:0 0 0 .15rem rgba(37,99,235,.35);
        }
        body{font-family:"Plus Jakarta Sans",ui-sans-serif,system-ui}

        /* Buttons */
        .btn{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1rem;border-radius:.75rem;
             font-size:.9rem;font-weight:600;line-height:1.1;transition:all .18s ease;box-shadow:0 1px 0 rgba(0,0,0,.03)}
        .btn:focus-visible{outline:none;box-shadow:var(--ring)}
        .btn-primary{background:var(--brand-blue);color:#fff}
        .btn-primary:hover{background:var(--brand-blue-500)}
        .btn-dark{background:var(--brand-black);color:#fff}
        .btn-outline{background:#fff;color:var(--ink);border:1px solid #e5e7eb}

        /* Forms */
        .input{width:100%;border:1px solid #e5e7eb;border-radius:.75rem;padding:.625rem .875rem;background:#fff;
               transition:border-color .15s, box-shadow .15s}
        .input:focus{outline:none;border-color:var(--brand-blue);box-shadow:var(--ring)}
        .label{display:block;font-size:.8rem;font-weight:600;color:#0f172a;margin-bottom:.35rem}

        /* Modal (for blocked popup) */
        .modal.hidden{display:none}
        .modal{position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center}
        .modal-backdrop{position:absolute;inset:0;background:rgba(0,0,0,.45)}
        .modal-card{position:relative;background:#fff;width:100%;max-width:640px;border-radius:1rem;
                    box-shadow:0 25px 50px rgba(0,0,0,.25);display:flex;flex-direction:column;overflow:hidden}
        .modal-head{padding:14px 18px;border-bottom:1px solid #edf2f7;display:flex;align-items:center;justify-content:space-between}
        .modal-body{padding:18px;max-height:70vh;overflow:auto}
        .modal-foot{padding:14px 18px;border-top:1px solid #edf2f7;display:flex;gap:.5rem;justify-content:flex-end}
        .modal-x{font-size:20px;line-height:1;color:#475569}
    </style>
</head>
<body class="min-h-screen bg-white text-slate-900">
@include('layouts.partials.nav')
    <!-- Full-page center -->
    <div class="min-h-screen flex items-center justify-center px-4">
        <!-- Card -->
        <div class="w-full max-w-5xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xl">
            <div class="grid md:grid-cols-2">

                <!-- LEFT: hero-like brand panel -->
                <aside class="relative hidden md:flex">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#0B0F19] via-black to-[#0B0F19]"></div>
                    <div class="pointer-events-none absolute -top-20 -left-20 h-60 w-60 rounded-full bg-blue-600/25 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-blue-500/20 blur-3xl"></div>

                    <div class="relative w-full py-12 px-10 sm:px-12 text-white">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-3 py-1 text-sm uppercase tracking-wider text-blue-200">
                            Civil Engineering · Software Suite
                        </span>

                        <h1 class="mt-8 text-3xl font-bold leading-tight">
                            Tools that make engineering workflows effortless
                        </h1>

                        <p class="mt-3 max-w-sm text-md text-gray-200/90">
                            One account for all products. Manage licenses, activate devices securely, and stay productive online or offline.
                        </p>

                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="inline-flex items-center rounded-full border border-white/20 px-3 py-1 text-sm bg-white/10 text-white/90">Integrator</span>
                            <span class="inline-flex items-center rounded-full border border-white/20 px-3 py-1 text-sm bg-white/10 text-white/90">Analyzer</span>
                            <span class="inline-flex items-center rounded-full border border-white/20 px-3 py-1 text-sm bg-white/10 text-white/90">More coming…</span>
                        </div>

                        <ul class="mt-12 space-y-2 text-md text-gray-200/90">
                            <li class="flex items-start gap-2 items-center">
                                <span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                Unified dashboard & licensing
                            </li>
                            <li class="flex items-start gap-2 items-center">
                                <span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                Secure activation with offline support
                            </li>
                            <li class="flex items-start gap-2 items-center">
                                <span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                Integrates with Robot Structural Analysis
                            </li>
                        </ul>
                    </div>
                </aside>

                <!-- RIGHT: form panel -->
                <main class="bg-white p-6 sm:p-12">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

</body>
</html>
