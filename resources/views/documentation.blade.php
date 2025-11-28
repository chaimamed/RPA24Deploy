@extends('layouts.app')
@section('title', 'Product Documentation | RPA24 Suite')

@section('header', 'Official Documentation Center')
@section('subheader', 'Comprehensive guides and validated references for the RPA24 Integrator & Analyzer Suite.')

@section('content')
<div class="relative overflow-hidden bg-slate-50 dark:bg-slate-950 transition-colors duration-300">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(88,105,255,0.12),_transparent_55%),_radial-gradient(circle_at_bottom,_rgba(37,211,171,0.12),_transparent_60%)] dark:bg-[radial-gradient(circle_at_top,_rgba(88,105,255,0.18),_transparent_55%),_radial-gradient(circle_at_bottom,_rgba(37,211,171,0.18),_transparent_60%)]"></div>
    <div class="relative max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-16 text-slate-900 dark:text-slate-50 transition-colors duration-300">
        <section class="mb-16 grid gap-10 lg:grid-cols-[2fr,1fr] items-center">
            <div class="space-y-6">
                <p class="inline-flex items-center text-xs font-semibold uppercase tracking-[0.25em] text-sky-500/80 dark:text-sky-300/80">
                    RPA24 Integrator 4 . Official Desktop Suite
                </p>
                <h1 class="text-4xl md:text-5xl font-black leading-tight">Connect Autodesk Robot workflows with <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-500 via-indigo-500 to-violet-500 dark:from-sky-300 dark:via-indigo-400 dark:to-violet-500">express technical precision</span>.</h1>
                <p class="text-lg text-slate-700 dark:text-slate-200/80 max-w-2xl">This documentation hub guides structural engineering teams through installation, orchestration, and validation for the RPA24 Integrator & Analyzer stack. Crafted for fast reading, rich context, and comfortable dark/light consumption.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('downloads') }}" class="group inline-flex items-center px-6 py-3 rounded-full bg-gradient-to-r from-sky-500 to-indigo-500 text-white font-semibold uppercase tracking-wider text-sm hover:shadow-sky-500/40 hover:shadow-[0_0_35px] transition duration-200 dark:text-slate-950">
                        <svg class="w-5 h-5 mr-2 transition group-hover:translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download Desktop Suite
                    </a>
                    <a href="#troubleshooting" class="inline-flex items-center px-6 py-3 rounded-full border border-slate-300 text-slate-700 text-sm font-semibold tracking-wide hover:border-slate-700 hover:text-slate-900 transition dark:border-slate-500/40 dark:text-slate-200 dark:hover:border-slate-50/70 dark:hover:text-white">Need help? Jump to FAQ</a>
                </div>
                <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs uppercase tracking-wide text-slate-500 dark:text-slate-300/80">
                    <div><dt class="text-slate-400 dark:text-slate-400/80">Runtime</dt><dd class="text-lg font-semibold text-slate-900 dark:text-white">.NET 6</dd></div>
                    <div><dt class="text-slate-400 dark:text-slate-400/80">Robot API</dt><dd class="text-lg font-semibold text-slate-900 dark:text-white">RSA 2022+</dd></div>
                    <div><dt class="text-slate-400 dark:text-slate-400/80">Validation</dt><dd class="text-lg font-semibold text-slate-900 dark:text-white">Diff Engine</dd></div>
                    <div><dt class="text-slate-400 dark:text-slate-400/80">Support</dt><dd class="text-lg font-semibold text-slate-900 dark:text-white">24h SLA</dd></div>
                </dl>
            </div>
            <div class="relative">
                <div class="absolute inset-0 blur-3xl bg-gradient-to-br from-sky-500/20 via-indigo-500/10 to-purple-500/10 dark:from-sky-500/30 dark:via-indigo-500/20 dark:to-purple-500/20 -z-10"></div>
                <div class="rounded-3xl bg-white/80 dark:bg-slate-900/70 backdrop-blur-xl border border-slate-200 dark:border-slate-700/50 shadow-2xl shadow-slate-200/60 dark:shadow-sky-900/30 p-8 space-y-5">
                    <h3 class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500 dark:text-slate-400">Mission Brief</h3>
                    <p class="text-base text-slate-700 dark:text-slate-100 leading-relaxed">"RPA24 Integrator 4 is engineered for fast-turnaround deliverables, controlled concurrency, and regulator-ready reporting. Every module has an accompanying hands-on recipe."</p>
                    <div class="grid gap-3 text-sm">
                        <div class="flex items-center justify-between rounded-2xl bg-slate-100 dark:bg-slate-800/70 px-4 py-3 border border-slate-200 dark:border-slate-700">
                            <span class="font-semibold text-slate-900 dark:text-slate-100">Integrator Engine</span>
                            <span class="text-sky-600 dark:text-sky-400">Batch + OLE</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl bg-slate-100 dark:bg-slate-800/70 px-4 py-3 border border-slate-200 dark:border-slate-700">
                            <span class="font-semibold text-slate-900 dark:text-slate-100">Analyzer Studio</span>
                            <span class="text-emerald-600 dark:text-emerald-400">Diff & QA</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl bg-slate-100 dark:bg-slate-800/70 px-4 py-3 border border-slate-200 dark:border-slate-700">
                            <span class="font-semibold text-slate-900 dark:text-slate-100">Lifecycle Tools</span>
                            <span class="text-fuchsia-600 dark:text-fuchsia-400">Licensing</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-8 lg:grid-cols-[250px,1fr]">
            <aside class="bg-white/80 border border-slate-200 rounded-2xl p-6 backdrop-blur-md sticky top-8 h-fit shadow-xl shadow-slate-200/50 dark:bg-slate-900/60 dark:border-slate-800/60 dark:shadow-none">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500 dark:text-slate-400">Doc Index</h3>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 dark:bg-slate-800 dark:text-slate-300">v4.0</span>
                </div>

                <nav class="space-y-5 text-sm text-slate-700 dark:text-slate-200">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-sky-500 dark:text-sky-400 mb-2">Start</p>
                        <a href="#overview" class="block rounded-xl px-3 py-2 hover:bg-slate-100 transition font-semibold dark:hover:bg-slate-800/80">Product Overview</a>
                        <a href="#install" class="block rounded-xl px-3 py-2 hover:bg-slate-100 transition dark:hover:bg-slate-800/80">Install & Prep</a>
                        <a href="#activation" class="block rounded-xl px-3 py-2 hover:bg-slate-100 transition dark:hover:bg-slate-800/80">License & Security</a>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-sky-500 dark:text-sky-400 mb-2">Integrator</p>
                        <a href="#pipeline" class="block rounded-xl px-3 py-2 hover:bg-slate-100 transition dark:hover:bg-slate-800/80">Automation Pipeline</a>
                        <a href="#batch" class="block rounded-xl px-3 py-2 hover:bg-slate-100 transition dark:hover:bg-slate-800/80">Batch Tasks</a>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-sky-500 dark:text-sky-400 mb-2">Analyzer</p>
                        <a href="#analysis" class="block rounded-xl px-3 py-2 hover:bg-slate-100 transition dark:hover:bg-slate-800/80">Scenario Diff</a>
                        <a href="#reporting" class="block rounded-xl px-3 py-2 hover:bg-slate-100 transition dark:hover:bg-slate-800/80">Reporting</a>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-rose-500 dark:text-rose-400 mb-2">Support</p>
                        <a href="#troubleshooting" class="block rounded-xl px-3 py-2 bg-rose-200/60 border border-rose-300 font-semibold hover:border-rose-500 transition dark:bg-rose-500/10 dark:border-rose-500/30 dark:hover:border-rose-400">FAQ & Codes</a>
                        <a href="#contact" class="block rounded-xl px-3 py-2 hover:bg-slate-100 transition dark:hover:bg-slate-800/80">Priority Support</a>
                    </div>
                </nav>
            </aside>

            <main class="space-y-16 text-slate-900 dark:text-slate-100 transition-colors duration-300">
                <section id="overview" class="rounded-3xl border border-white/40 bg-white/80 dark:border-white/5 dark:bg-white/5 backdrop-blur-lg p-8 shadow-[0_25px_55px_-25px_rgba(15,23,42,.2)] dark:shadow-[0_25px_55px_-25px_rgba(15,23,42,.8)]">
                    <div class="flex flex-wrap items-center gap-3 mb-4 text-xs uppercase tracking-[0.4em] text-slate-500 dark:text-slate-400">01 · Overview</div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Product Description & Professional Context</h2>
                    <p class="mt-3 text-slate-700 dark:text-slate-200/90">RPA24 Integrator 4 orchestrates Autodesk Robot Structural Analysis automation while the Analyzer ensures outputs remain audit-ready. Explore modules below.</p>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <article class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-sky-400/60 transition dark:border-slate-700 dark:bg-slate-900/70">
                            <p class="text-xs uppercase tracking-[0.3em] text-sky-500 dark:text-sky-300">Integrator</p>
                            <h3 class="text-xl font-semibold mt-2">Automation Fabric</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-300 mt-2">Batch commands, RSA OLE binding, and deterministic logging operate on a non-blocking pipeline.</p>
                            <ul class="mt-3 text-xs space-y-1 text-slate-500 dark:text-slate-400">
                                <li>• Validated reporting</li>
                                <li>• Queue aware batching</li>
                                <li>• Host-safe thread guards</li>
                            </ul>
                        </article>
                        <article class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-emerald-400/60 transition dark:border-slate-700 dark:bg-slate-900/70">
                            <p class="text-xs uppercase tracking-[0.3em] text-emerald-500 dark:text-emerald-300">Analyzer</p>
                            <h3 class="text-xl font-semibold mt-2">Validation Layer</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-300 mt-2">Snapshot comparisons, diff reporting, and compliance exports packaged for reviewers.</p>
                            <ul class="mt-3 text-xs space-y-1 text-slate-500 dark:text-slate-400">
                                <li>• Scenario capture</li>
                                <li>• Outlier surfacing</li>
                                <li>• Evidence packs</li>
                            </ul>
                        </article>
                    </div>
                </section>

                <section id="install" class="rounded-3xl border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-slate-100 p-8 dark:border-white/5 dark:from-slate-900/80 dark:via-slate-900/60 dark:to-slate-900/30">
                    <div class="flex flex-wrap items-center gap-3 mb-4 text-xs uppercase tracking-[0.4em] text-slate-500 dark:text-slate-400">02 · Installation</div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Installation Guide</h2>
                    <p class="mt-3 text-slate-700 dark:text-slate-300">Execute this checklist on a validated Windows workstation before launching the Integrator.</p>
                    <div class="mt-6 grid gap-6 lg:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-950/40">
                            <h3 class="text-sm uppercase tracking-[0.3em] text-slate-500 dark:text-slate-400">Technical Requirements</h3>
                            <ul class="mt-4 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                                <li class="flex items-start gap-3">
                                    <span class="w-2 h-2 rounded-full bg-sky-500 dark:bg-sky-400 mt-1.5"></span>
                                    Windows 10/11 Pro 64-bit with .NET 6 Desktop Runtime.
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-2 h-2 rounded-full bg-sky-500 dark:bg-sky-400 mt-1.5"></span>
                                    Autodesk RSA 2022, 2023, or 2024 with licensed seats.
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-2 h-2 rounded-full bg-sky-500 dark:bg-sky-400 mt-1.5"></span>
                                    Local administrator elevation for registry/service writes.
                                </li>
                            </ul>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 space-y-4 dark:border-slate-800 dark:bg-slate-950/40">
                            <h3 class="text-sm uppercase tracking-[0.3em] text-slate-500 dark:text-slate-400">Deployment Flow</h3>
                            <ol class="space-y-3 text-sm text-slate-700 dark:text-slate-300 list-decimal list-inside">
                                <li>Download installer from the secure portal (hash verified).</li>
                                <li>Run setup as Administrator, keep RSA closed during install.</li>
                                <li>Validate prerequisites; wizard will auto-provision missing runtimes.</li>
                                <li>Complete post-install smoke test (Integrator Diagnostics > Run).</li>
                            </ol>
                        </div>
                    </div>
                </section>

                <section id="activation" class="rounded-3xl border border-white/60 bg-white/80 backdrop-blur-lg p-8 dark:border-white/5 dark:bg-white/5">
                    <div class="flex flex-wrap items-center gap-3 mb-4 text-xs uppercase tracking-[0.4em] text-slate-500 dark:text-slate-400">03 · Licensing</div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">License Management & Activation</h2>
                    <p class="mt-3 text-slate-700 dark:text-slate-300">Online licenses handshake through TLS. Offline sites can use the secure token transfer below.</p>
                    <div class="mt-6 grid gap-7 lg:grid-cols-2">
                        <div class="rounded-2xl bg-white p-6 border border-slate-200 space-y-4 dark:bg-slate-950/40 dark:border-slate-800">
                            <h3 class="text-lg font-semibold">Online Activation</h3>
                            <ul class="text-sm text-slate-700 dark:text-slate-300 space-y-3">
                                <li>Sign in with your enforcement account to bind seats.</li>
                                <li>Machine fingerprint + license key are encrypted at rest.</li>
                                <li>Failed handshake attempts are logged in the Security Journal.</li>
                            </ul>
                        </div>
                        <div class="rounded-2xl bg-white p-6 border border-slate-200 space-y-4 dark:bg-slate-950/40 dark:border-slate-800">
                            <h3 class="text-lg font-semibold">Offline Token Workflow</h3>
                            <ol class="text-sm text-slate-700 dark:text-slate-300 list-decimal list-inside space-y-2">
                                <li>Capture the Machine ID from the activation dialog.</li>
                                <li>Generate an offline token from the Client Licensing Portal.</li>
                                <li>Transfer the token via USB (encrypted container recommended).</li>
                                <li>Paste the token to finalize the write and store audit logs.</li>
                            </ol>
                        </div>
                    </div>
                </section>

                <section id="pipeline" class="rounded-3xl border border-slate-200 bg-gradient-to-br from-indigo-100 via-white to-slate-50 p-8 dark:border-white/5 dark:from-indigo-900/70 dark:via-indigo-900/50 dark:to-indigo-900/30">
                    <div class="flex flex-wrap items-center gap-3 mb-4 text-xs uppercase tracking-[0.4em] text-slate-500 dark:text-slate-300">04 · Integrator</div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Automation Pipeline</h2>
                    <p class="mt-3 text-slate-700 dark:text-slate-200/80">The Integrator engine executes deterministic three-stage processing.</p>
                    <div class="mt-8 grid gap-5 lg:grid-cols-3">
                        <article class="rounded-2xl bg-white border border-slate-200 p-5 dark:bg-slate-950/40 dark:border-slate-800">
                            <p class="text-xs text-sky-500 dark:text-sky-300 uppercase">Input Definition</p>
                            <h3 class="text-xl font-semibold mt-2">Structured Intake</h3>
                            <p class="text-sm text-slate-700 dark:text-slate-300 mt-2">CSV manifests + RSA templates validated against schema and stored in isolated workspaces.</p>
                        </article>
                        <article class="rounded-2xl bg-white border border-slate-200 p-5 dark:bg-slate-950/40 dark:border-slate-800">
                            <p class="text-xs text-sky-500 dark:text-sky-300 uppercase">Concurrent Engine</p>
                            <h3 class="text-xl font-semibold mt-2">Non-blocking Threads</h3>
                            <p class="text-sm text-slate-700 dark:text-slate-300 mt-2">Task queue orchestrator keeps UI responsive while invoking RSA OLE automation in isolation.</p>
                        </article>
                        <article class="rounded-2xl bg-white border border-slate-200 p-5 dark:bg-slate-950/40 dark:border-slate-800">
                            <p class="text-xs text-sky-500 dark:text-sky-300 uppercase">Output & Audit</p>
                            <h3 class="text-xl font-semibold mt-2">Evidence Reporting</h3>
                            <p class="text-sm text-slate-700 dark:text-slate-300 mt-2">Reports export to PDF/JSON bundles, hashed and ready for regulator uploads.</p>
                        </article>
                    </div>
                </section>

                <section id="batch" class="rounded-3xl border border-white/60 bg-white/80 backdrop-blur-lg p-8 dark:border-white/5 dark:bg-white/5">
                    <div class="flex flex-wrap items-center gap-3 mb-4 text-xs uppercase tracking-[0.4em] text-slate-500 dark:text-slate-400">05 · Batch Ops</div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Batch Task Configuration</h2>
                    <p class="mt-3 text-slate-700 dark:text-slate-300">Use the configuration manifest below to orchestrate large scenario sets.</p>
                    <div class="mt-6 rounded-2xl bg-slate-900/5 border border-slate-200 shadow-inner p-6 dark:bg-slate-950/60 dark:border-slate-800">
                        <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 uppercase tracking-[0.25em] mb-4">
                            <span>rpa24.batch.yml</span>
                            <span>Sample</span>
                        </div>
                        <pre class="text-[13px] leading-6 text-slate-800 dark:text-slate-200 font-mono overflow-auto"><code>manifest:
  version: 4.0
  author: team.integrator

engine:
  threads: 4
  retryOnOleFault: true

tasks:
  - name: Lateral_Loads_Sweep
    template: rsa_templates/lateral.rtd
    parameters:
      drift_limit: 0.025
      combinations: 48
  - name: Gravity_Set
    template: rsa_templates/gravity.rtd
    parameters:
      combinations: 32
      check: ULS</code></pre>
                    </div>
                </section>

                <section id="analysis" class="rounded-3xl border border-emerald-200 bg-gradient-to-br from-emerald-50 via-white to-slate-50 p-8 dark:border-white/5 dark:from-emerald-900/60 dark:via-slate-950/50 dark:to-slate-950/40">
                    <div class="flex flex-wrap items-center gap-3 mb-4 text-xs uppercase tracking-[0.4em] text-slate-600 dark:text-slate-200/80">06 · Analyzer</div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Scenario Analysis & Differential Reporting</h2>
                    <p class="mt-3 text-slate-700 dark:text-slate-200/80">Analyzer generates side-by-side snapshots with measured variance surfaces.</p>
                    <div class="mt-6 grid gap-6 lg:grid-cols-2">
                        <article class="rounded-2xl bg-white border border-emerald-200 p-6 dark:bg-slate-950/40 dark:border-emerald-500/40">
                            <h3 class="text-lg font-semibold">Snapshot Diff Tool</h3>
                            <p class="text-sm text-slate-700 dark:text-slate-200 mt-2">Highlight displacement, internal force, or section property deviations with threshold flags.</p>
                            <ul class="mt-3 text-sm text-slate-600 dark:text-slate-300 space-y-2">
                                <li>Precision overlay for pre vs post update.</li>
                                <li>CSV + PDF export with review metadata.</li>
                                <li>Automatic regression evidence pack.</li>
                            </ul>
                        </article>
                        <article class="rounded-2xl bg-white border border-emerald-200 p-6 dark:bg-slate-950/40 dark:border-emerald-500/40">
                            <h3 class="text-lg font-semibold">Scenario Timeline</h3>
                            <div class="mt-4 space-y-5">
                                <div class="flex gap-4">
                                    <div class="w-1 bg-emerald-500 dark:bg-emerald-400 rounded-full"></div>
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.3em] text-emerald-500 dark:text-emerald-300">Capture</p>
                                        <p class="text-sm text-slate-700 dark:text-slate-200">Take baseline snapshot at approved model state.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-1 bg-emerald-500 dark:bg-emerald-400 rounded-full"></div>
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.3em] text-emerald-500 dark:text-emerald-300">Compare</p>
                                        <p class="text-sm text-slate-700 dark:text-slate-200">Run analyzer diff with targeted tolerance bands.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-1 bg-emerald-500 dark:bg-emerald-400 rounded-full"></div>
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.3em] text-emerald-500 dark:text-emerald-300">Report</p>
                                        <p class="text-sm text-slate-700 dark:text-slate-200">Export validation kit for design review or regulator uploads.</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                </section>

                <section id="troubleshooting" class="rounded-3xl border border-rose-200 bg-rose-50 p-8 dark:border-rose-500/40 dark:bg-rose-500/5">
                    <div class="flex flex-wrap items-center gap-3 mb-4 text-xs uppercase tracking-[0.4em] text-rose-500 dark:text-rose-200">07 · Support</div>
                    <h2 class="text-3xl font-bold text-rose-900 dark:text-white">Troubleshooting & FAQ</h2>
                    <p class="mt-3 text-rose-900/70 dark:text-rose-50/80">Targeted responses for the most reported events.</p>
                    <div class="mt-6 space-y-6">
                        <article class="rounded-2xl border border-rose-200 bg-white p-6 dark:border-rose-500/50 dark:bg-slate-950/60">
                            <header class="flex items-center gap-3 text-rose-500 dark:text-rose-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <div>
                                    <p class="text-xs uppercase tracking-[0.4em]">ERR_RSA_OLE_001</p>
                                    <p class="text-lg font-semibold text-rose-900 dark:text-white">Autodesk Robot Connection Failed</p>
                                </div>
                            </header>
                            <p class="mt-4 text-sm text-slate-700 dark:text-slate-200/90">Integrator could not bind to the RSA OLE automation layer.</p>
                            <ol class="mt-4 list-decimal list-inside text-sm text-slate-700 dark:text-slate-200 space-y-2">
                                <li>Launch RSA manually and confirm license/updates.</li>
                                <li>Restart Integrator with <span class="font-semibold">Run as administrator</span>.</li>
                                <li>Open `rpa24-config.json` and verify RSA path + version.</li>
                            </ol>
                        </article>
                        <article class="rounded-2xl border border-amber-200 bg-white p-6 dark:border-amber-400/50 dark:bg-slate-950/60">
                            <header class="flex items-center gap-3 text-amber-500 dark:text-amber-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                                <div>
                                    <p class="text-xs uppercase tracking-[0.4em]">LIC_OFFLINE_002</p>
                                    <p class="text-lg font-semibold text-amber-900 dark:text-white">License Key Offline Failure</p>
                                </div>
                            </header>
                            <p class="mt-4 text-sm text-slate-700 dark:text-slate-200/90">Use the offline token exchange.</p>
                            <ol class="mt-4 list-decimal list-inside text-sm text-slate-700 dark:text-slate-200 space-y-2">
                                <li>Note Machine ID from the activation panel.</li>
                                <li>Generate offline token via the Licensing Portal.</li>
                                <li>Paste token and confirm success log entry.</li>
                            </ol>
                        </article>
                    </div>
                    <p class="mt-6 text-sm text-slate-700 dark:text-slate-200/80 border-t border-rose-200 dark:border-white/10 pt-4">Need deeper help? See the <a href="#error-codes" class="underline decoration-rose-500/70 hover:decoration-rose-400 dark:decoration-rose-300/70 dark:hover:decoration-rose-200">Error Codes Reference</a> or raise a Priority Support Ticket.</p>
                </section>

                <section id="reporting" class="rounded-3xl border border-slate-200 bg-white/90 backdrop-blur-lg p-8 dark:border-white/5 dark:bg-white/5">
                    <div class="flex flex-wrap items-center gap-3 mb-4 text-xs uppercase tracking-[0.4em] text-slate-500 dark:text-slate-400">08 · Error Codes</div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Common Error Codes</h2>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        @php
                            $codes = [
                                ['code' => 'ERR_RSA_OLE_001', 'desc' => 'RSA automation handshake failed'],
                                ['code' => 'ERR_RSA_JOB_010', 'desc' => 'Batch terminated before RSA completion'],
                                ['code' => 'LIC_OFFLINE_002', 'desc' => 'Offline activation token rejected'],
                                ['code' => 'CFG_MANIFEST_009', 'desc' => 'YAML manifest schema mismatch']
                            ];
                        @endphp
                        @foreach($codes as $item)
                            <article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-950/40">
                                <p class="text-xs uppercase tracking-[0.4em] text-slate-500 dark:text-slate-400">{{ $item['code'] }}</p>
                                <h3 class="text-lg font-semibold text-slate-900 dark:text-white mt-2">{{ $item['desc'] }}</h3>
                                <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">Open Diagnostics → Logs to extract full trace with timestamp and host ID.</p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="contact" class="rounded-3xl border border-indigo-200 bg-gradient-to-r from-indigo-50 via-white to-sky-50 p-8 dark:border-white/5 dark:from-indigo-500/30 dark:via-sky-500/20 dark:to-transparent">
                    <div class="flex flex-wrap items-center gap-3 mb-4 text-xs uppercase tracking-[0.4em] text-slate-600 dark:text-slate-100">09 · Support</div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Priority Support & Resources</h2>
                    <p class="mt-3 text-slate-700 dark:text-slate-100/80">Escalate complex incidents directly to our engineering desk.</p>
                    <div class="mt-6 grid gap-6 lg:grid-cols-2">
                        <article class="rounded-2xl bg-white border border-slate-200 p-6 dark:bg-slate-950/40 dark:border-slate-800">
                            <h3 class="text-lg font-semibold">Help Center</h3>
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-200/80">Access runbooks, hotfix notes, and API schemas.</p>
                            <a href="{{ route('help') }}" class="inline-flex items-center text-sm font-semibold text-sky-600 mt-4 hover:text-sky-500 dark:text-sky-300 dark:hover:text-sky-200">Visit Help Center →</a>
                        </article>
                        <article class="rounded-2xl bg-white border border-slate-200 p-6 dark:bg-slate-950/40 dark:border-slate-800">
                            <h3 class="text-lg font-semibold">Open Ticket</h3>
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-200/80">Attach logs, manifest, and last known RSA state.</p>
                            <a href="mailto:support@rpa24.io" class="inline-flex items-center text-sm font-semibold text-sky-600 mt-4 hover:text-sky-500 dark:text-sky-300 dark:hover:text-sky-200">support@rpa24.io</a>
                        </article>
                    </div>
                </section>
            </main>
        </section>
    </div>
</div>

@endsection