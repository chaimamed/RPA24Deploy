@extends('layouts.app')
@section('title','Home')

@section('content')
<!-- Hero -->

<section class="relative px-20 overflow-hidden  bg-gradient-to-b from-[#0B0F19] via-black to-[#0B0F19] text-white">
    <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-blue-600/20 blur-3xl"></div>
    <div class="absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-blue-500/10 blur-3xl"></div>

    <div class="relative w-full px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid items-center gap-8 md:grid-cols-2">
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
                       class="group relative inline-flex items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 px-7 py-3 text-base font-semibold text-white shadow-xl shadow-blue-900/10 transition-all duration-300 before:absolute before:inset-0 before:bg-gradient-to-r before:from-white/30 before:via-white/5 before:to-white/0 before:opacity-0 before:transition-all before:duration-700 before:hover:opacity-100 hover:scale-105 hover:shadow-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                        <span class="relative z-10 flex items-center gap-2">
                            <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                            <span class="font-bold tracking-wide">Explore Products</span>
                        </span>
                    </a>
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-medium text-white/90 transition hover:bg-white/10">
                        View Dashboard
                    </a>
                </div>
            </div>

            <div class="w-full">
                <div class="relative border-transparent bg-transparent">
                    <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-gradient-to-br from-slate-900/40 via-slate-800/30 to-slate-900/40 shadow-[0_25px_60px_rgba(4,9,21,0.65)]">
                        <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/20 via-indigo-500/10 to-cyan-400/10 blur-3xl"></div>
                        <img
                            src="{{ asset('media/Hero.gif') }}"
                            alt="Autodesk-inspired engineering workflow render"
                            class="relative z-10 w-full h-64 md:h-96 object-cover object-center select-none"
                            loading="lazy"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-transparent via-black/20 to-black/60"></div>
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 flex items-center justify-between px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-white/70">
                            <span class="inline-flex items-center gap-2 text-blue-200">
                                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                Revit · Robot · Inventor
                            </span>
                            <span class="text-white/60">Real-time BIM workflow</span>
                        </div>
                    </div>

                    <!-- Floating stat badge -->
                    <div class="absolute -left-6 bottom-10 hidden md:flex flex-col gap-1 rounded-2xl border border-white/15 bg-white/10 px-5 py-4 text-left backdrop-blur">
                        <p class="text-xs uppercase tracking-[0.35em] text-blue-200">Projects</p>
                        <p class="text-2xl font-bold text-white">+320</p>
                        <span class="text-xs text-blue-100/80">delivered this quarter</span>
                    </div>

                    <div class="absolute -right-6 top-8 hidden md:flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur">
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold text-lg">24</div>
                        <div>
                            <p class="text-xs text-slate-200">Avg. savings</p>
                            <p class="text-lg font-semibold text-white">18 hrs/week</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="how-it-works"
    class="relative w-full px-4 sm:px-6 lg:px-8 py-24 bg-transparent">
    <div class="absolute inset-x-0 top-20 -z-10 mx-auto h-72 w-72 rounded-full bg-indigo-600/20 dark:bg-purple-500/15 blur-[180px] pointer-events-none"></div>

    <div class="relative mx-auto flex max-w-6xl flex-col items-center gap-6 text-center">

        <div class="flex items-center space-x-2 p-2 px-4 rounded-full border border-blue-500/50 bg-blue-500/10 dark:border-blue-300/30 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 shadow-md">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span class="text-sm font-semibold tracking-wide">RPA Integrator Logic</span>
        </div>

        <div class="relative w-full p-4">
            
            <div class="absolute inset-0 -m-0.5 rounded-3xl opacity-50 blur-xl transition-opacity duration-500 bg-gradient-to-tr from-blue-500/60 via-indigo-600/60 to-purple-600/60 dark:from-blue-700/60 dark:via-indigo-800/60 dark:to-purple-800/60"></div>

            <div class="relative overflow-hidden rounded-2xl md:rounded-[2rem] border border-gray-300/60 dark:border-white/10 bg-white/80 backdrop-blur-md dark:bg-gray-800/80 shadow-2xl dark:shadow-[0_25px_80px_rgba(0,0,0,0.5)] transition-all duration-500">
                
                <div class="relative pt-[56.25%]">
                    
                    <div class="absolute inset-0 w-full h-full">
                        <video 
                            class="w-full h-full object-cover rounded-2xl md:rounded-[2rem]"
                            src="/path/to/your/logiciel-rpa-integrator-video.mp4" 
                            title="RPA24 Integrator Logiceil How-to"
                            poster="/path/to/your/video-poster.jpg"
                            controls 
                            loading="lazy">
                            <source src="/path/to/your/logiciel-rpa-integrator-video.webm" type="video/webm">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    
                </div>
            </div>
            
        </div>
        </div>
</section>
<!-- About the Software Section -->
<section class="my-35 max-w-full mx-auto px-6 pt-20 relative overflow-hidden bg-transparent dark:bg-transparent text-gray-900 dark:text-gray-100">
    
    <div class="absolute inset-0 z-0 opacity-70 dark:opacity-20 pointer-events-none mix-blend-screen dark:mix-blend-normal" style="background-image: radial-gradient(rgba(99,102,241,0.15) 1px, transparent 1px); background-size: 20px 20px;"></div>

    <div class="relative z-10 max-w-7xl mx-auto">
        <div class="text-center mb-16 lg:mb-20">
            <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight bg-gradient-to-r from-blue-600 via-indigo-700 to-purple-600 dark:from-blue-400 dark:via-indigo-300 dark:to-purple-400 bg-clip-text text-transparent pb-1">
                Professional Desktop Software & Powerful Features
            </h2>
            <p class="mt-4 text-xl text-black dark:text-gray-300 max-w-4xl mx-auto">
                Our suite integrates seamlessly, offering essential features and a secure, high-performance desktop experience.
            </p>
        </div>

        @php
            $cards = [
                // Initial 3 Feature Cards (from section 1)
                
                [
                    'title' => 'Load Combination Manager',
                    'description' => 'Create and manage complex load combinations with automatic code compliance checking.',
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>',
                    'variant' => 'feature',
                ],
                [
                    'title' => 'Real-time Validation',
                    'description' => 'Instant error detection and validation to ensure calculations meet code requirements.',
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                    'variant' => 'feature',
                ],
                [
                    'title' => 'Data Export & Import',
                    'description' => 'Seamless data transfer between Robot Structural Analysis and your workflow.',
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>',
                    'variant' => 'feature',
                ],
                [
                    'title' => 'Advanced Calculations',
                    'description' => 'Perform complex structural calculations with precision and reliability.',
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>',
                    'variant' => 'feature',
                ],
                [
                    'title' => 'Report Generation',
                    'description' => 'Generate professional reports and documentation for your projects.',
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 1 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
                    'variant' => 'feature',
                ],
            ];
        @endphp
        
        <div x-data="{ 
                cards: $el.querySelectorAll('.card-slide'), 
                currentSlide: 0, 
                get slideCount() { return this.cards.length },
                get cardWidth() { return this.cards[0] ? this.cards[0].offsetWidth + 32 : 0 }, // Card width + gap (gap-8 is 32px)
                autoplayInterval: null,
                init() {
                    // Set up autoplay
                    this.startAutoplay();
                },
                startAutoplay() {
                    this.autoplayInterval = setInterval(() => {
                        this.nextSlide();
                    }, 4000); // Change slide every 4 seconds
                },
                stopAutoplay() {
                    clearInterval(this.autoplayInterval);
                },
                nextSlide() {
                    this.currentSlide = (this.currentSlide + 1) % this.slideCount;
                },
                prevSlide() {
                    this.currentSlide = (this.currentSlide - 1 + this.slideCount) % this.slideCount;
                },
                get offset() {
                    // Calculate the necessary offset to center the current card visually
                    // This is complex for centering in a loop, simplifying to left-alignment for cleaner code
                    // Offset will be - (currentSlide * cardWidth)
                    return -(this.currentSlide * this.cardWidth);
                }
            }" 
            @mouseover="stopAutoplay()" 
            @mouseleave="startAutoplay()"
            class="relative"
        >
            <div class="overflow-x-clip py-4">
                <div 
                    class="flex gap-8 transition-transform duration-700 ease-in-out" 
                    :style="`transform: translateX(${offset}px)`"
                >
                    @foreach($cards as $card)
                        @if($card['variant'] === 'desktop')
                            <div class="card-slide shrink-0 w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.3333%-2rem)] max-w-full">
                                <div class="group relative overflow-hidden rounded-3xl border border-white/60 dark:border-white/10 bg-white shadow-xl dark:bg-gray-900/40 backdrop-blur-3xl p-8 dark:shadow-2xl transition-all duration-500 hover:shadow-indigo-500/30 dark:hover:shadow-blue-400/40 hover:scale-[1.02] h-full">
                                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/0 via-blue-500/0 to-purple-500/0 group-hover:from-indigo-500/10 group-hover:via-blue-500/10 group-hover:to-purple-500/10 transition-all duration-500"></div>
                                    <div class="absolute right-0 top-0 h-40 w-40 -translate-y-12 translate-x-12 rounded-full bg-indigo-500/20 dark:bg-indigo-400/30 blur-3xl transition-all duration-500 group-hover:scale-150 group-hover:opacity-70"></div>
                                    <div class="relative z-10">
                                        <div class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-100 to-blue-200 dark:from-indigo-700/50 dark:to-blue-700/50 backdrop-blur-lg shadow-xl ring-2 ring-indigo-100 dark:ring-white/10">
                                            {!! $card['icon'] !!}
                                        </div>
                                        <h3 class="text-2xl font-bold !text-gray-900 dark:!text-white">{{ $card['title'] }}</h3>
                                        <p class="mt-3 text-base leading-relaxed !text-gray-600 dark:!text-gray-400">
                                            {{ $card['description'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if($card['variant'] === 'feature')
                            <div class="card-slide shrink-0 w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.3333%-2rem)] max-w-full">
                                <article class="group relative overflow-hidden rounded-3xl border border-gray-200 dark:border-white/10 bg-white shadow-xl dark:bg-gray-900/80 transition-all duration-300 hover:shadow-2xl dark:hover:shadow-indigo-500/30 hover:ring-4 hover:ring-indigo-100 dark:hover:ring-indigo-900/50 h-full">
                                    <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600"></div>
                                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                        <div class="absolute -right-8 -bottom-8 h-40 w-40 rounded-full bg-blue-100/70 dark:bg-blue-500/10 blur-3xl"></div>
                                    </div>
                                    <div class="relative z-10 flex flex-col gap-4 p-8">
                                        <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-700/50 dark:to-indigo-700/50 shadow-md ring-1 ring-blue-500/20 dark:ring-blue-400/20">
                                            {!! $card['icon'] !!}
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $card['title'] }}</h3>
                                            <p class="mt-2 text-base text-gray-600 dark:text-gray-400">
                                                {{ $card['description'] }}
                                            </p>
                                        </div>
                                        <div class="mt-4 inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-300 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors duration-300">
                                            Explore Details
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                            </svg>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="absolute inset-y-0 left-0 flex items-center">
                <button 
                    @click="prevSlide()" 
                    :disabled="currentSlide === 0"
                    class="p-3 lg:p-4 bg-white/70 dark:bg-gray-800/70 backdrop-blur-sm rounded-r-full shadow-lg text-indigo-600 dark:text-indigo-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-300 -ml-6 lg:-ml-8"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
            </div>
            <div class="absolute inset-y-0 right-0 flex items-center">
                <button 
                    @click="nextSlide()" 
                    :disabled="currentSlide >= slideCount - (window.innerWidth >= 1024 ? 3 : window.innerWidth >= 640 ? 2 : 1)"
                    class="p-3 lg:p-4 bg-white/70 dark:bg-gray-800/70 backdrop-blur-sm rounded-l-full shadow-lg text-indigo-600 dark:text-indigo-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-300 -mr-6 lg:-mr-8"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
            
            <div class="flex justify-center mt-8 space-x-2">
                <template x-for="(card, index) in cards" :key="index">
                    <button 
                        @click="currentSlide = index" 
                        class="h-2 rounded-full transition-all duration-300"
                        :class="index === currentSlide ? 'w-6 bg-indigo-600 dark:bg-indigo-400' : 'w-2 bg-gray-300 dark:bg-gray-700'"
                    ></button>
                </template>
            </div>
        </div>
        
    </div>
</section>
<br><br><br>

  

<script>
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) &&
        window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark')
    } else {
        document.documentElement.classList.remove('dark')
    }

    function toggleDarkMode() {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.theme = 'light';
        } else {
            document.documentElement.classList.add('dark');
            localStorage.theme = 'dark';
        }
    }
</script>

<!-- Versions & Release Notes Section -->
<section id="versions" class="w-full bg-black dark:bg-black mt-28 justify-center items-center px-20 mx-auto">
    <div class="w-full px-4 sm:px-6 lg:px-8 py-12">

    <div class="text-center md:text-left md:flex md:items-end md:justify-between gap-6">

        <div>

            <span class="inline-flex items-center gap-2 rounded-full border border-blue-500/40 bg-blue-500/10 px-4 py-1 text-xs font-semibold uppercase tracking-[0.35em] text-blue-300">

                Releases

            </span>

            <h2 class="mt-4 text-3xl sm:text-4xl font-bold tracking-tight text-black dark:text-white">Version Center</h2>

            <p class="mt-2 text-base text-gray-300 max-w-2xl">

                Stay on top of the latest builds, track historical releases, and preview what is coming next for both Integrator and Analyzer.

            </p>

        </div>

        <a href="{{ route('downloads') }}" class="inline-flex items-center gap-2 rounded-2xl border border-gray-700 bg-gray-800/50 px-4 py-2 text-sm font-semibold text-white hover:border-blue-500 hover:bg-blue-500/10 transition">

            View all builds

            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>

                </svg>

        </a>

        </div>



    <div class="mt-12 space-y-10">

        <div class="grid gap-8 lg:grid-cols-2">

            <!-- Latest Release Highlight -->

            <div class="relative overflow-hidden rounded-3xl border border-gray-200 dark:border-gray-700 bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-600 text-white px-10 py-12 shadow-2xl">

                <div class="absolute inset-0 opacity-20 mix-blend-screen">

                    <div class="absolute -top-24 -left-10 h-64 w-64 rounded-full bg-white blur-3xl"></div>

                    <div class="absolute bottom-0 right-0 h-48 w-48 rounded-full bg-purple-200 blur-3xl"></div>

                </div>

                <div class="relative z-10 space-y-6">

                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tracking-wider uppercase">

                        <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>

                        Latest Stable

                    </span>

                    <div>

                        <p class="text-xs uppercase tracking-[0.4em] text-white/70">RPA24 Integrator</p>

                        <h3 class="mt-2 text-4xl font-bold tracking-tight">Version 2.4.0</h3>

                        <p class="mt-2 text-base text-white/80">Released Oct 02, 2025</p>

                    </div>

                    <ul class="space-y-4 text-sm text-white/90">

                        <li class="flex items-start gap-3">

                            <svg class="w-5 h-5 text-emerald-300 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>

                </svg>

                            Adaptive spectrum presets with real-time code validation.

                        </li>

                        <li class="flex items-start gap-3">

                            <svg class="w-5 h-5 text-emerald-300 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>

                            </svg>

                            New multi-core solver pipeline for 2x faster load combinations.

                        </li>

                        <li class="flex items-start gap-3">

                            <svg class="w-5 h-5 text-emerald-300 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>

                            </svg>

                            Redesigned validation reports with branded export themes.

                        </li>

                    </ul>

                    <div class="flex flex-wrap gap-3 pt-4">

                        <a href="{{ route('downloads') }}"

                           class="inline-flex items-center gap-2 rounded-2xl bg-white/95 px-5 py-3 text-sm font-semibold text-gray-900 shadow-lg shadow-white/30 transition hover:bg-white">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>

                            </svg>

                            Download 2.4.0

                        </a>

                        <a href="{{ route('forum.index') }}"

                           class="inline-flex items-center gap-2 rounded-2xl border border-white/40 px-5 py-3 text-sm font-semibold text-white/90 transition hover:bg-white/10">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2z"/>

                            </svg>

                            Read release notes

                        </a>

            </div>

                </div>

        </div>



            <!-- Secondary highlight cards -->

            <div class="space-y-6">

                <article class="rounded-3xl border border-gray-200 dark:border-gray-700 bg-white/90 dark:bg-gray-900/70 backdrop-blur-xl shadow-lg p-6">

                    <div class="flex items-center justify-between gap-3 flex-wrap">

                        <div>

                            <p class="text-xs uppercase tracking-[0.35em] text-gray-500 dark:text-gray-400">Analyzer</p>

                            <h3 class="text-2xl font-semibold !text-black dark:!text-white">Version 1.8.2</h3>

                            <p class="text-sm text-gray-600 dark:text-gray-400">Beta · Released Dec 08, 2024</p>

                        </div>

                        <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300 px-3 py-1 text-xs font-semibold gap-2">

                            <span class="h-2 w-2 rounded-full bg-amber-500 dark:bg-amber-300 animate-pulse"></span>

                            Beta track

                        </span>

                    </div>

                    <ul class="mt-4 text-sm text-gray-700 dark:text-gray-300 space-y-2">

                        <li class="flex items-start gap-2">

                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-purple-500"></span>

                            Scenario snapshots + diff viewer for quick comparisons.

                        </li>

                        <li class="flex items-start gap-2">

                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-purple-500"></span>

                            Dynamic chart presets with custom themes.

                        </li>

                    </ul>

                    <div class="mt-5 flex flex-wrap gap-3">

                        <a href="{{ route('downloads') }}" class="inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2 text-xs font-semibold text-white shadow-lg hover:bg-purple-500">

                            Download beta

                        </a>

                        <a href="#contact" class="text-xs font-semibold uppercase tracking-[0.3em] text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">

                            Join testers

                        </a>

                    </div>

                </article>



                <article class="rounded-3xl border border-dashed border-gray-300 dark:border-gray-700 bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:from-gray-900 dark:via-gray-900 dark:to-gray-950 p-6 shadow-inner">

                    <div class="flex flex-wrap items-center justify-between gap-3">

                        <div>

                            <p class="text-xs uppercase tracking-[0.35em] text-gray-500 dark:text-gray-400">Roadmap</p>

                            <h3 class="text-xl font-semibold !text-black dark:!text-white">Next release: Analyzer 1.9.0</h3>

                            <p class="text-sm text-gray-600 dark:text-gray-400">Targeting Q1 2026 · Focused on automation & reporting</p>

                        </div>

                        <button class="inline-flex items-center gap-2 rounded-xl bg-gray-900 text-white px-4 py-2 text-xs font-semibold shadow-lg shadow-gray-900/30 dark:bg-white dark:text-gray-900 transition hover:translate-y-0.5">

                            Notify me

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m1 4h4"/>

                </svg>

                        </button>

            </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3 text-sm text-gray-700 dark:text-gray-300">

                        <div>

                            <p class="text-xs uppercase tracking-[0.25em] text-gray-500 dark:text-gray-400">Focus</p>

                            <p class="font-semibold">Automations</p>

                        </div>

                        <div>

                            <p class="text-xs uppercase tracking-[0.25em] text-gray-500 dark:text-gray-400">Status</p>

                            <p class="font-semibold">In development</p>

                        </div>

                        <div>

                            <p class="text-xs uppercase tracking-[0.25em] text-gray-500 dark:text-gray-400">Owner</p>

                            <p class="font-semibold">Analyzer team</p>

                        </div>

                    </div>

                </article>

            </div>

        </div>



        <!-- Version Timeline -->

        <div class="rounded-3xl border border-gray-200 dark:border-gray-800 bg-gradient-to-b from-white via-white to-gray-50 dark:from-gray-900 dark:via-gray-900 dark:to-gray-950 p-8 shadow-xl">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">

                <div>

                    <p class="text-xs font-semibold tracking-[0.35em] text-gray-500 dark:text-gray-400 uppercase">History</p>

                    <h3 class="text-2xl font-bold !text-black dark:!text-white">Version Timeline</h3>

                </div>

                <a href="#contact" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">

                    Request feature

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>

                </svg>

                </a>

            </div>



            <div class="space-y-6 relative pl-5">

                <span class="absolute left-5 top-3 bottom-3 w-0.5 bg-gradient-to-b from-blue-500/70 via-gray-300/40 to-transparent dark:from-blue-400/80 dark:via-gray-700/40"></span>



                @php

                    $releases = [

                        [

                            'version' => '2.4.0',

                            'product' => 'Integrator',

                            'date' => 'Oct 02, 2025',

                            'status' => 'Latest',

                            'highlights' => ['Adaptive spectrum presets', 'Parallel solver engine']

                        ],

                        [

                            'version' => '2.1.0',

                            'product' => 'Integrator',

                            'date' => 'Apr 15, 2025',

                            'status' => 'Major',

                            'highlights' => ['Load library refactor', 'Robot link watchdog']

                        ],

                        [

                            'version' => '1.8.2',

                            'product' => 'Analyzer',

                            'date' => 'Dec 08, 2024',

                            'status' => 'Beta',

                            'highlights' => ['Scenario snapshots', 'Dynamic chart presets']

                        ],

                        [

                            'version' => '1.5.0',

                            'product' => 'Analyzer',

                            'date' => 'Jul 19, 2024',

                            'status' => 'Preview',

                            'highlights' => ['Model scrubber', 'Batch export CLI']

                        ],

                    ];

                @endphp



                @foreach($releases as $release)

                    <article class="relative pl-6 rounded-2xl bg-white/60 dark:bg-gray-900/60 border border-gray-200/70 dark:border-gray-800/80 p-4 shadow-sm hover:shadow-lg transition">

                        <span class="absolute -left-0.5 top-7 h-3 w-3 rounded-full border-2 border-white dark:border-gray-900 bg-gradient-to-br from-blue-500 to-purple-500 shadow"></span>

                        <div class="flex flex-wrap items-center gap-x-3 gap-y-2">

                            <span class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-500 dark:text-gray-400">{{ $release['status'] }}</span>

                            <span class="inline-flex items-center rounded-full border border-gray-200 dark:border-gray-700 px-3 py-1 text-xs font-semibold text-gray-700 dark:text-gray-200">

                                {{ $release['product'] }}

                            </span>

                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $release['date'] }}</span>

                        </div>

                        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">

                            <h4 class="text-xl font-bold !text-black dark:!text-white">v{{ $release['version'] }}</h4>

                            <a href="{{ route('downloads') }}" class="text-xs font-semibold uppercase tracking-[0.3em] text-blue-600 dark:text-blue-400 hover:underline">

                                Get build

                            </a>

                        </div>

                        <ul class="mt-3 grid gap-2 sm:grid-cols-2 text-sm text-gray-700 dark:text-gray-300">

                            @foreach($release['highlights'] as $highlight)

                                <li class="flex items-start gap-2">

                                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-500 dark:bg-blue-400"></span>

                                    {{ $highlight }}

                                </li>

                            @endforeach

                        </ul>

                    </article>

                @endforeach

            </div>

        </div>

    </div>
    </div>
</section>








<!-- Products Section -->
<section id="products" class="w-full mt-20 px-20  sm:px-6 lg:px-20 py-12 sm:py-20">
    <div class="text-center mb-16">
        <h2 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-black dark:text-transparent dark:bg-clip-text bg-none dark:bg-gradient-to-r dark:from-white dark:via-blue-500 dark:to-blue-600 transition-colors duration-300">
            Our Software Suite
        </h2>
        <p class="mt-4 text-xl text-black dark:text-gray-300 max-w-4xl mx-auto transition-colors duration-300 hover:text-gray-700 dark:hover:text-gray-300">
            Two powerful applications designed to work together seamlessly
        </p>
    </div>

    <div class="grid gap-10 md:grid-cols-2 mt-12 animate-in fade-in slide-in-from-bottom-8 duration-700">
        
        <article class="group relative overflow-hidden rounded-[34px] border border-gray-100/70 dark:border-white/10 bg-white/20 dark:bg-slate-900/60 p-8 sm:p-10 shadow-[0_22px_70px_rgba(15,23,42,0.08)] dark:shadow-[0_28px_90px_rgba(0,0,0,0.55)] transition-all duration-500 hover:scale-[1.01] hover:border-blue-400/70 dark:hover:border-blue-400/80 backdrop-blur-sm">
            <div class="absolute right-0 top-0 h-56 w-56 -translate-y-24 translate-x-10 rounded-full bg-blue-500/15 dark:bg-blue-600/25 blur-3xl transition duration-500 group-hover:bg-blue-500/25 dark:group-hover:bg-blue-600/35"></div>
            
            <div class="relative">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-blue-50/80 dark:bg-blue-900/40 px-3 py-1 text-sm font-semibold text-blue-700 dark:text-blue-200 border border-blue-200/60 dark:border-blue-700/50">
                    <svg class="w-4 h-4 text-blue-700 dark:text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Production Ready
                </div>
                
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">RPA24 Integrator</h3>
                <p class="mt-4 text-lg leading-relaxed text-gray-700 dark:text-gray-200">
                    The complete solution for seismic analysis and load combination management. 
                    Seamlessly integrate with Robot Structural Analysis to streamline your structural 
                    engineering workflow. Generate response spectra, manage load combinations, and 
                    validate calculations with confidence.
                </p>
                
                <ul class="mt-8 grid gap-4 text-base text-gray-600 dark:text-gray-300 sm:grid-cols-2 border-t border-gray-200/70 dark:border-white/10 pt-6">
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-blue-100/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Spectrum generation & load combinations</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-blue-100/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Robot Structural Analysis integration</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-blue-100/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Real-time validation & error checking</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-blue-100/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Offline mode with secure activation</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-blue-100/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Code-compliant calculations</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-blue-100/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Professional report generation</span>
                    </li>
                </ul>
                
                <div class="mt-10 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('downloads') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600/90 px-6 py-3 text-base font-semibold text-white shadow-lg shadow-blue-500/40 transition duration-300 ease-in-out hover:bg-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download Now
                    </a>
                    <a href="{{ route('dashboard') }}" class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl border border-gray-200 dark:border-white/15 bg-white/80 dark:bg-transparent px-6 py-3 text-base font-semibold text-gray-900 dark:text-white transition duration-300 hover:border-blue-400 dark:hover:border-blue-400">
                        View Dashboard
                    </a>
                </div>
            </div>
        </article>

        <article class="group relative overflow-hidden rounded-[34px] border border-gray-100/70 dark:border-white/10 bg-white/80 dark:bg-slate-900/60 p-8 sm:p-10 shadow-[0_22px_70px_rgba(15,23,42,0.08)] dark:shadow-[0_28px_90px_rgba(0,0,0,0.55)] transition-all duration-500 hover:scale-[1.01] hover:border-purple-400/70 dark:hover:border-purple-400/80 backdrop-blur-2xl">
            <div class="absolute right-0 top-0 h-56 w-56 -translate-y-24 translate-x-10 rounded-full bg-purple-500/15 dark:bg-purple-600/25 blur-3xl transition duration-500 group-hover:bg-purple-500/25 dark:group-hover:bg-purple-600/35"></div>
            
            <div class="relative">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-purple-50/80 dark:bg-purple-900/40 px-3 py-1 text-sm font-semibold text-purple-700 dark:text-purple-200 border border-purple-200/60 dark:border-purple-700/50">
                    <svg class="w-4 h-4 text-purple-700 dark:text-purple-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11 3a1 1 0 100 2h2a1 1 0 100-2h-2zM9 5a1 1 0 011-1h6a1 1 0 110 2h-6a1 1 0 01-1-1zm0 4a1 1 0 011-1h6a1 1 0 110 2h-6a1 1 0 01-1-1zm0 4a1 1 0 011-1h6a1 1 0 110 2h-6a1 1 0 01-1-1zM4 3h1v1a1 1 0 002 0V3h1v1a1 1 0 002 0V3h1v1a1 1 0 002 0V3h1v1a1 1 0 002 0V3h1v1a1 1 0 002 0V3h1V2h-2a1 1 0 00-1 1v1h-1V3a1 1 0 00-2 0v1h-1V3a1 1 0 00-2 0v1h-1V3a1 1 0 00-2 0v1h-1V3a1 1 0 00-2 0v1H5V3a1 1 0 00-1 1v1H3V3a1 1 0 00-1-1H0v1h1v1a1 1 0 002 0V3h1V2z"/>
                    </svg>
                    Beta Available
                </div>
                
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">RPA24 Analyzer</h3>
                <p class="mt-4 text-lg leading-relaxed text-gray-700 dark:text-gray-200">
                    Advanced model analysis and result exploration tool. Import structural models, 
                    perform rapid checks, and visualize data with powerful diagnostics. Compare 
                    scenarios, identify critical design points, and export insights for your reports.
                </p>

                <ul class="mt-8 grid gap-4 text-base text-gray-600 dark:text-gray-300 sm:grid-cols-2 border-t border-gray-200/70 dark:border-white/10 pt-6">
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-purple-100/70 dark:bg-purple-500/15 text-purple-600 dark:text-purple-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Fast import & smart preprocessing</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-purple-100/70 dark:bg-purple-500/15 text-purple-600 dark:text-purple-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Visual diagnostics & charting</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-purple-100/70 dark:bg-purple-500/15 text-purple-600 dark:text-purple-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Scenario comparisons in one click</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-purple-100/70 dark:bg-purple-500/15 text-purple-600 dark:text-purple-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Export to reports & drawings</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-purple-100/70 dark:bg-purple-500/15 text-purple-600 dark:text-purple-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Advanced filtering & search</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-purple-100/70 dark:bg-purple-500/15 text-purple-600 dark:text-purple-300 shadow-inner shadow-white/40 dark:shadow-black/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-gray-900 dark:text-gray-100">Interactive data visualization</span>
                    </li>
                </ul>

                <div class="mt-10 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('downloads') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-purple-600/90 px-6 py-3 text-base font-semibold text-white shadow-lg shadow-purple-500/40 transition duration-300 ease-in-out hover:bg-purple-500 focus:outline-none focus:ring-4 focus:ring-purple-200 dark:focus:ring-purple-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download Beta
                    </a>
                    <a href="#contact" class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl border border-gray-200 dark:border-white/15 bg-white/80 dark:bg-transparent px-6 py-3 text-base font-semibold text-gray-900 dark:text-white transition duration-300 hover:border-purple-400 dark:hover:border-purple-400">
                        Learn More
                    </a>
                </div>
            </div>
        </article>
    </div>
</section>
<br><br><br>

<!-- How to Download Section -->
<section class="w-full mt-20 px-20 sm:px-20 lg:px-20">
    <div class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-gradient-to-br from-blue-50 via-gray-50 to-purple-50/50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-900 p-8 sm:p-12 shadow-xl dark:shadow-2xl">
        <div class="grid gap-8 lg:grid-cols-2 lg:gap-12 items-center">
            <div>
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tight !text-black dark:!text-white">How to Get Started</h2>
                <p class="mt-4 text-lg !text-black dark:!text-white">
                    Download and install our professional desktop software in just a few simple steps.
                </p>
                
                <div class="mt-8 space-y-6">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 dark:bg-blue-600 text-white dark:text-white font-bold shadow-lg">
                                1
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold !text-black dark:!text-white">Create Your Account</h3>
                            <p class="mt-1 text-sm !text-black dark:!text-white">
                                Sign up for a free account to access the download portal and manage your licenses.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 dark:bg-blue-600 text-white dark:text-white font-bold shadow-lg">
                                2
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold !text-black dark:!text-white">Download the Installer</h3>
                            <p class="mt-1 text-sm !text-black dark:!text-white">
                                Visit the downloads page and get the latest version of the software (.exe file) for Windows.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 dark:bg-blue-600 text-white dark:text-white font-bold shadow-lg">
                                3
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold !text-black dark:!text-white">Install & Activate</h3>
                            <p class="mt-1 text-sm !text-black dark:!text-white">
                                Run the installer, follow the setup wizard, and activate using your license key from the dashboard.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 dark:bg-blue-600 text-white dark:text-white font-bold shadow-lg">
                                4
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold !text-black dark:!text-white">Start Working</h3>
                            <p class="mt-1 text-sm !text-black dark:!text-white">
                                Launch the application and begin streamlining your structural analysis workflow immediately.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/90 backdrop-blur-sm p-6 shadow-lg dark:shadow-xl">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 dark:from-blue-600 dark:to-blue-700 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold !text-black dark:!text-white">System Requirements</h4>
                            <p class="text-xs !text-black dark:!text-white">Windows Desktop Application</p>
                        </div>
                    </div>
                    <ul class="space-y-2 text-sm !text-black dark:!text-white">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Windows 10 or later (64-bit)
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            .NET Framework 4.8 or later
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Autodesk Robot Structural Analysis
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            ~50 MB available disk space
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<br><br>



<section id="bundles" class="py-24 px-20 sm:py-32 bg-gray-100 dark:bg-gray-950">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center mb-16">
            <h2 class="text-base font-semibold leading-7 text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">
                Value Bundles
            </h2>
            <p class="mt-2 text-4xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-5xl">
                Maximize Value with RPA24 Packs
            </p>
            <p class="mt-6 text-lg leading-8 text-gray-600 dark:text-gray-400">
                Get the desktop license, premium web access, and dedicated support combined for optimal savings and productivity.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-3 xl:gap-12">

            <div class="flex flex-col rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-xl transition-shadow duration-300 hover:shadow-2xl">
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Starter Pack</h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Essential tools for independent engineers.</p>
                    
                    <p class="mt-6">
                        <span class="text-4xl font-extrabold text-gray-900 dark:text-white">€549</span>
                        <span class="text-base font-medium text-gray-400 dark:text-gray-600 line-through ml-2">€600</span>
                    </p>
                    <p class="text-sm font-semibold text-green-600 dark:text-green-400 mt-1">Save 8.5%</p>

                    <a href="{{ Route::has('checkout') ? route('checkout', ['bundle' => 'starter']) : url('/checkout?bundle=starter') }}" class="mt-8 block w-full rounded-lg bg-indigo-600 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-700 transition-colors">
                        Choose Starter Pack
                    </a>
                </div>

                <div class="p-8 pt-0 border-t border-gray-200 dark:border-gray-800">
                    <h4 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400 mb-4">What's Included</h4>
                    <ul role="list" class="space-y-4">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">RPA24 Basic Desktop License (Perpetual)</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">1 Year of Standard Support & Updates</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">5 Web App Documentation Seats</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="relative flex flex-col rounded-xl border-2 border-indigo-500 bg-white dark:bg-gray-800 shadow-2xl ring-4 ring-indigo-500/30">
                <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                    <span class="inline-flex items-center rounded-full bg-indigo-600 px-4 py-1 text-xs font-semibold text-white shadow-md uppercase tracking-wider">
                        Most Popular
                    </span>
                </div>
                
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Professional Suite</h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">The complete solution for growing teams.</p>
                    
                    <p class="mt-6">
                        <span class="text-4xl font-extrabold text-gray-900 dark:text-white">€1,299</span>
                        <span class="text-base font-medium text-gray-400 dark:text-gray-600 line-through ml-2">€1,600</span>
                    </p>
                    <p class="text-sm font-semibold text-green-600 dark:text-green-400 mt-1">Save 18.8%</p>

                    <a href="{{ Route::has('checkout') ? route('checkout', ['bundle' => 'pro']) : url('/checkout?bundle=pro') }}" class="mt-8 block w-full rounded-lg bg-indigo-600 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-500/50">
                        Select Pro Suite
                    </a>
                </div>

                <div class="p-8 pt-0 border-t border-indigo-500/30 dark:border-indigo-500/50">
                    <h4 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400 mb-4">What's Included</h4>
                    <ul role="list" class="space-y-4">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">**2** RPA24 Pro Desktop Licenses (Perpetual)</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">**2** Years of Priority Support & All Updates</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Unlimited Web App Documentation Seats</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">1 Hour Setup Consultation</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="flex flex-col rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-xl transition-shadow duration-300 hover:shadow-2xl">
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Volume Pack</h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">For academic or large project deployments.</p>
                    
                    <p class="mt-6">
                        <span class="text-4xl font-extrabold text-gray-900 dark:text-white">Custom</span>
                        <span class="text-base font-medium text-gray-500 dark:text-gray-400 ml-2">Quote</span>
                    </p>
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-500 mt-1">Maximum Savings</p>

                    <a href="{{ Route::has('contact') ? route('contact', ['type' => 'volume']) : url('/contact?type=volume') }}" class="mt-8 block w-full rounded-lg bg-gray-200 dark:bg-gray-800 py-3 text-center text-sm font-semibold text-indigo-700 dark:text-indigo-400 hover:bg-gray-300 dark:hover:bg-gray-700 transition-colors">
                        Request a Quote
                    </a>
                </div>

                <div class="p-8 pt-0 border-t border-gray-200 dark:border-gray-800">
                    <h4 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400 mb-4">What's Included</h4>
                    <ul role="list" class="space-y-4">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Custom number of Licenses (5+)</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Dedicated Account Manager</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mr-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.857a.75.75 0 00-1.214-.886l-3.236 4.316-1.928-1.929a.75.75 0 00-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.333z" clip-rule="evenodd" /></svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Custom Installation & Training</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
    </div>
</section>

<!-- CTA Section -->
<section class="w-full my-20 px-4 sm:px-6 lg:px-8">
    <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-b from-[#0B0F19] via-black to-[#0B0F19] text-white p-8 sm:p-12 lg:p-16 shadow-2xl transition-all duration-500">
        <!-- Decorative Gradient Orbs -->
        <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-blue-600/20 blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-blue-500/10 blur-3xl"></div>
        
        <!-- Shine Effect -->
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
        
        <div class="relative z-10">
            <div class="max-w-4xl mx-auto text-center lg:text-left">
                <!-- Badge/Icon -->
                <div class="inline-flex items-center justify-center mb-6">
                    <div class="flex items-center gap-2 px-3 py-1 rounded-full border border-white/10 bg-white/5 text-xs uppercase tracking-wider text-blue-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span>Get Started Today</span>
                    </div>
                </div>
                
                <!-- Heading -->
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight tracking-tight text-white mb-6">
                    Ready to Transform Your Workflow?
                </h2>
                
                <!-- Description -->
                <p class="text-base leading-7 text-gray-300 mb-10 max-w-2xl mx-auto lg:mx-0">
                    Join engineers worldwide who trust our software for their critical structural analysis projects. 
                    <span class="font-semibold text-blue-300">Download today</span> and experience the difference.
                </p>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3">
                    @guest
                        <a href="{{ route('register') }}" 
                           class="group/btn relative inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-medium text-white shadow-lg shadow-blue-600/25 transition-all duration-300 hover:bg-blue-500 hover:scale-105 hover:shadow-xl hover:shadow-blue-600/40">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            <span>Create Free Account</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                        <a href="{{ route('login') }}" 
                           class="group/btn inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-medium text-white/90 transition-all duration-300 hover:bg-white/10 hover:scale-105">
                            <span>Sign In</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('downloads') }}" 
                           class="group/btn relative inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-medium text-white shadow-lg shadow-blue-600/25 transition-all duration-300 hover:bg-blue-500 hover:scale-105 hover:shadow-xl hover:shadow-blue-600/40">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Download Software</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                        <a href="{{ route('dashboard') }}" 
                           class="group/btn inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-medium text-white/90 transition-all duration-300 hover:bg-white/10 hover:scale-105">
                            <span>Go to Dashboard</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    @endguest
                </div>
                
                <!-- Trust Indicators -->
                <div class="mt-12 flex flex-wrap items-center justify-center lg:justify-start gap-6 sm:gap-8 text-sm text-gray-300">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Free Trial Available</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>No Credit Card Required</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>24/7 Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="relative overflow-hidden bg-slate-950 text-slate-100">
    <!-- Layered Waves -->
    <div class="absolute inset-x-0 -top-16 h-32 pointer-events-none select-none opacity-90">
        <svg class="w-full h-full" viewBox="0 0 1440 320" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="footerWaveGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#22d3ee"/>
                    <stop offset="50%" stop-color="#6366f1"/>
                </linearGradient>
            </defs>
            <path fill="url(#footerWaveGradient)" fill-opacity="0.35" d="M0,96L80,85.3C160,75,320,53,480,64C640,75,800,117,960,122.7C1120,128,1280,96,1360,80L1440,64L1440,0L1360,0C1280,0,1120,0,960,0C800,0,640,0,480,0C320,0,160,0,80,0L0,0Z"/>
            <path fill="#0f172a" fill-opacity="0.85" d="M0,192L80,176C160,160,320,128,480,101.3C640,75,800,53,960,69.3C1120,85,1280,139,1360,165.3L1440,192L1440,0L1360,0C1280,0,1120,0,960,0C800,0,640,0,480,0C320,0,160,0,80,0L0,0Z"/>
        </svg>
    </div>

    <!-- Background accents -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950"></div>
        <div class="absolute inset-0 opacity-40 mix-blend-lighten" style="background: radial-gradient(circle at 20% 20%, rgba(79,70,229,0.2), transparent 45%), radial-gradient(circle at 80% 30%, rgba(14,165,233,0.25), transparent 35%), radial-gradient(circle at 70% 80%, rgba(236,72,153,0.2), transparent 45%);"></div>
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 50px 50px;"></div>
    </div>

    <div class="relative w-full px-4 sm:px-6 lg:px-10 xl:px-16 pt-24 pb-10 lg:pb-14">
        <!-- CTA strip -->
        <div class="mb-16">
            <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-r from-slate-900/70 via-slate-900/40 to-transparent p-6 sm:p-10">
                <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-cyan-500/20 blur-3xl"></div>
                <div class="absolute -left-10 bottom-0 h-40 w-40 rounded-full bg-indigo-500/30 blur-3xl"></div>
                <div class="relative flex flex-col lg:flex-row gap-8 lg:items-center">
                    <div class="flex-1 space-y-3">
                        <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.3em] text-cyan-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-cyan-300"></span>
                            Stay ahead
                        </span>
                        <h3 class="text-3xl sm:text-4xl font-bold text-white leading-tight">
                            Join 10k+ engineers shipping smarter structures.
                        </h3>
                        <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                            Monthly release notes, early access to beta tools, and curated resources straight from our engineering team.
                        </p>
                    </div>
                    <form class="w-full max-w-lg flex flex-col sm:flex-row gap-3 sm:gap-4">
                        <label for="newsletter-email" class="sr-only">Email</label>
                        <input id="newsletter-email" type="email" placeholder="Enter your email" class="flex-1 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-slate-400 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/30 focus:outline-none transition"/>
                        <button type="button" class="group inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-500/25 transition hover:scale-[1.02]">
                            Get updates
                            <svg class="ml-2 h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Footer -->
        <div class="grid gap-10 md:gap-12 lg:grid-cols-5">
            <div class="lg:col-span-2 space-y-6">
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-cyan-400 via-indigo-500 to-purple-500 blur-lg opacity-70"></div>
                        <div class="relative h-14 w-14 rounded-2xl border border-white/20 bg-white/5 p-3 backdrop-blur">
                            <svg viewBox="0 0 24 24" fill="none" class="h-full w-full text-white">
                                <path d="M12 2L3 7l9 5 9-5-9-5Zm0 10-9-5v10l9 5 9-5V7l-9 5Z" fill="currentColor" fill-opacity=".8"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-semibold tracking-[0.4em] text-slate-400 uppercase">RPA24</p>
                        <p class="text-lg font-bold text-white">Engineering Software</p>
                    </div>
                </div>
                <p class="text-sm text-slate-300 max-w-xl leading-relaxed">
                    We craft reliable, lightning-fast structural analysis software so you can focus on designing resilient infrastructure. Trusted by global firms for more than a decade.
                </p>
                <div class="flex flex-wrap gap-3">
                    @php
                        $footerSocial = [
                            ['label' => 'LinkedIn', 'icon' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z'],
                            ['label' => 'Twitter', 'icon' => 'M23.954 4.569c-.885.39-1.83.654-2.825.775a4.93 4.93 0 002.163-2.723 9.82 9.82 0 01-3.127 1.184 4.916 4.916 0 00-8.383 4.482A13.94 13.94 0 011.671 3.149a4.822 4.822 0 001.523 6.573 4.903 4.903 0 01-2.228-.616v.06a4.919 4.919 0 003.946 4.827 4.902 4.902 0 01-2.224.084 4.93 4.93 0 004.6 3.417 9.868 9.868 0 01-6.102 2.105c-.395 0-.779-.023-1.17-.067a13.945 13.945 0 007.557 2.212c9.054 0 14.004-7.496 14.004-13.986 0-.213-.004-.425-.014-.636a9.936 9.936 0 002.46-2.548z'],
                            ['label' => 'GitHub', 'icon' => 'M12 0C5.37 0 0 5.373 0 12c0 5.303 3.438 9.8 8.205 11.387.6.113.82-.258.82-.577v-2.04c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.088-.745.084-.729.084-.729 1.205.084 1.84 1.237 1.84 1.237 1.07 1.832 2.807 1.306 3.492.997.108-.776.417-1.306.762-1.606-2.665-.305-5.468-1.334-5.468-5.93 0-1.311.47-2.382 1.237-3.222-.124-.302-.536-1.524.117-3.176 0 0 1.008-.323 3.3 1.23a11.52 11.52 0 016.002 0c2.29-1.553 3.297-1.23 3.297-1.23.653 1.652.242 2.874.118 3.176.77.84 1.236 1.911 1.236 3.222 0 4.61-2.807 5.624-5.478 5.929.43.372.82 1.102.82 2.222v3.293c0 .319.192.694.802.576C20.565 21.796 24 17.3 24 12c0-6.627-5.373-12-12-12z']
                        ];
                    @endphp
                    @foreach($footerSocial as $item)
                        <a href="#" class="group inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 backdrop-blur text-white transition hover:scale-110 hover:bg-white/20 hover:border-cyan-200/60" aria-label="{{ $item['label'] }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="{{ $item['icon'] }}"/>
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.4em] text-slate-400 mb-4">Products</p>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#products"><span class="h-1 w-1 rounded-full bg-cyan-300"></span>RPA24 Integrator</a></li>
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#products"><span class="h-1 w-1 rounded-full bg-cyan-300"></span>RPA24 Analyzer</a></li>
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="{{ route('downloads') }}"><span class="h-1 w-1 rounded-full bg-cyan-300"></span>Downloads</a></li>
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#"><span class="h-1 w-1 rounded-full bg-cyan-300"></span>Documentation</a></li>
                </ul>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.4em] text-slate-400 mb-4">Company</p>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#"><span class="h-1 w-1 rounded-full bg-indigo-300"></span>About us</a></li>
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#"><span class="h-1 w-1 rounded-full bg-indigo-300"></span>Contact</a></li>
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#"><span class="h-1 w-1 rounded-full bg-indigo-300"></span>Support</a></li>
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#"><span class="h-1 w-1 rounded-full bg-indigo-300"></span>Blog</a></li>
                </ul>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.4em] text-slate-400 mb-4">Legal</p>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#"><span class="h-1 w-1 rounded-full bg-purple-300"></span>Privacy Policy</a></li>
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#"><span class="h-1 w-1 rounded-full bg-purple-300"></span>Terms of Service</a></li>
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#"><span class="h-1 w-1 rounded-full bg-purple-300"></span>License Agreement</a></li>
                    <li><a class="transition hover:text-white hover:tracking-wide inline-flex items-center gap-2" href="#"><span class="h-1 w-1 rounded-full bg-purple-300"></span>Cookie Policy</a></li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div class="mt-14 border-t border-white/5 pt-6 md:pt-8">
            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                <div class="space-y-1 text-center md:text-left">
                    <p class="text-sm text-slate-300">
                        &copy; {{ date('Y') }} <span class="font-semibold text-white">RPA24</span>. All rights reserved.
                    </p>
                    <p class="text-xs uppercase tracking-[0.4em] text-slate-500">Crafted with precision + empathy.</p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-4 text-sm text-slate-300">
                    <a href="#" class="hover:text-white transition">Status</a>
                    <span class="h-1 w-1 rounded-full bg-white/30"></span>
                    <a href="#" class="hover:text-white transition">Security</a>
                    <span class="h-1 w-1 rounded-full bg-white/30"></span>
                    <a href="#" class="hover:text-white transition">Sitemap</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom wave accent -->
    <div class="absolute inset-x-0 bottom-0 h-24 opacity-70 pointer-events-none">
        <svg class="w-full h-full" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#0f172a" d="M0,64L144,90.7C288,117,576,171,864,181.3C1152,192,1440,160,1440,160L1440,320L0,320Z"/>
        </svg>
    </div>
</footer>
@endsection
