<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    <!-- Brand font (optional) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        :root{
            --brand-blue:#2563eb; /* blue-600 */
            --brand-blue-500:#3b82f6;
            --brand-black:#0B0F19;
            --ink:#0f172a;
            --muted:#64748b;
            --ring:0 0 0 .15rem rgba(37,99,235,.35);
        }
        html,body{height:100%}
        body{
            font-family:"Plus Jakarta Sans", ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji";
            background:linear-gradient(180deg, #fafafa, #f5f7fb 60%, #eef2ff);
            color:var(--ink);
        }

        /* Buttons */
        .btn{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1rem;border-radius:.75rem;font-size:.9rem;font-weight:600;line-height:1.1;transition:all .18s ease;box-shadow:0 1px 0 rgba(0,0,0,.03)}
        .btn:focus-visible{outline:none;box-shadow:var(--ring)}
        .btn-primary{background:var(--brand-blue);color:#fff}
        .btn-primary:hover{background:var(--brand-blue-500)}
        .btn-dark{background:var(--brand-black);color:#fff}
        .btn-outline{background:#fff;color:var(--ink);border:1px solid #e5e7eb}
        .btn-ghost{background:transparent;color:var(--brand-blue)}

        /* Chips */
        .chip{display:inline-flex;align-items:center;padding:.4rem .7rem;border-radius:999px;border:1px solid #e5e7eb;background:#fff;color:#0f172a;font-weight:500;font-size:.78rem}

        /* Card */
        .card{background:#fff;border:1px solid rgba(15,23,42,.06);border-radius:1rem;box-shadow:0 10px 30px rgba(2,8,20,.05)}
        .card-soft{background:linear-gradient(180deg,#ffffff, #fbfbfd)}

        /* Modal (keep same hooks) */
        .modal.hidden{display:none}
        .modal{position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center}
        .modal-backdrop{position:absolute;inset:0;background:rgba(0,0,0,.45)}
        .modal-card{position:relative;background:#fff;width:100%;max-width:640px;border-radius:1rem;box-shadow:0 25px 50px rgba(0,0,0,.25);display:flex;flex-direction:column;overflow:hidden}
        .modal-head{padding:14px 18px;border-bottom:1px solid #edf2f7;display:flex;align-items:center;justify-content:space-between}
        .modal-body{padding:18px;max-height:70vh;overflow:auto}
        .modal-foot{padding:14px 18px;border-top:1px solid #edf2f7;display:flex;gap:.5rem;justify-content:flex-end}
        .modal-x{font-size:20px;line-height:1;color:#475569}

        /* Forms (light enhancements without plugins) */
        .input{width:100%;border:1px solid #e5e7eb;border-radius:.75rem;padding:.625rem .875rem;background:#fff;transition:border-color .15s, box-shadow .15s}
        .input:focus{outline:none;border-color:var(--brand-blue);box-shadow:var(--ring)}
        .label{display:block;font-size:.8rem;font-weight:600;color:#0f172a;margin-bottom:.35rem}
        .help{font-size:.75rem;color:#64748b}

        /* Header */
        .page-header h1{font-size:1.6rem;font-weight:700;color:#0f172a}
        .page-header .sub{font-size:.9rem;color:#64748b}
    </style>
</head>
<body class="antialiased">
    @include('layouts.partials.nav')

    <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
        @includeWhen(session('status') || session('error'), 'layouts.partials.flash')

        @hasSection('header')
            <header class="page-header mb-6 flex items-end justify-between">
                <div>
                    <h1>@yield('header')</h1>
                    @hasSection('subheader')
                        <p class="sub">@yield('subheader')</p>
                    @endif
                </div>
            </header>
        @endif

        @yield('content')
    </main>
</body>
</html>
