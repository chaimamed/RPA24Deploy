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
<script src="https://cdn.tailwindcss.com"></script>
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
            transition:background-color 0.3s ease, color 0.3s ease;
        }
        .dark body{
            background:linear-gradient(180deg, #0f172a, #1e293b 60%, #334155);
            color:#e2e8f0;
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
        .dark .card{background:#1e293b;border-color:rgba(255,255,255,.1)}
        .card-soft{background:linear-gradient(180deg,#ffffff, #fbfbfd)}
        .dark .card-soft{background:linear-gradient(180deg,#1e293b, #0f172a)}

        /* Modal (keep same hooks) */
        .modal.hidden{display:none}
        .modal{position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;padding:1rem}
        .modal-backdrop{position:absolute;inset:0;background:rgba(0,0,0,.5);backdrop-filter:blur(4px)}
        .modal-card{position:relative;background:#fff;width:100%;max-width:640px;border-radius:1.5rem;box-shadow:0 25px 50px rgba(0,0,0,.25);display:flex;flex-direction:column;overflow:hidden;max-height:90vh}
        .dark .modal-card{background:#1e293b;border:1px solid rgba(255,255,255,.1)}
        .modal-head{padding:18px 24px;border-bottom:1px solid #edf2f7;display:flex;align-items:center;justify-content:space-between}
        .dark .modal-head{border-bottom-color:rgba(255,255,255,.1)}
        .modal-body{padding:24px;max-height:70vh;overflow:auto}
        .modal-foot{padding:18px 24px;border-top:1px solid #edf2f7;display:flex;gap:.75rem;justify-content:flex-end}
        .dark .modal-foot{border-top-color:rgba(255,255,255,.1)}
        .modal-x{font-size:24px;line-height:1;color:#475569;cursor:pointer;transition:all .2s}
        .dark .modal-x{color:#94a3b8}
        .modal-x:hover{opacity:.7;transform:scale(1.1)}

        /* Forms (light enhancements without plugins) */
        .input{width:100%;border:1px solid #e5e7eb;border-radius:.75rem;padding:.625rem .875rem;background:#fff;transition:border-color .15s, box-shadow .15s}
        .dark .input{background:#0f172a;border-color:#334155;color:#e2e8f0}
        .input:focus{outline:none;border-color:var(--brand-blue);box-shadow:var(--ring)}
        .label{display:block;font-size:.8rem;font-weight:600;color:#0f172a;margin-bottom:.35rem}
        .dark .label{color:#e2e8f0}
        .help{font-size:.75rem;color:#64748b}
        .dark .help{color:#94a3b8}

        /* Header */
        .page-header{text-align:center}
        .page-header h1{font-size:1.6rem;font-weight:700;color:#0f172a}
        .page-header .sub{font-size:.9rem;color:#64748b}
        .dark .page-header h1{color:#f1f5f9}
        .dark .page-header .sub{color:#94a3b8}
    </style>
</head>
<body class="antialiased">
    @include('layouts.partials.nav')

    <main class="w-full">
        @includeWhen(session('status') || session('error'), 'layouts.partials.flash')

        @hasSection('header')
            <header class="page-header mb-6 flex flex-col items-center text-center gap-1">
                <div class="w-full">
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
