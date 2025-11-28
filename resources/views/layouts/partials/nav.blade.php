<header x-data="{ 
            mobileMenuOpen: false, 
            scrolled: false,
            darkMode: localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)
        }"
        x-init="
            $watch('darkMode', value => {
                localStorage.setItem('darkMode', value);
                if (value) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            });
            if (darkMode) {
                document.documentElement.classList.add('dark');
            }
        "
        @scroll.window="scrolled = window.scrollY > 20"
        class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
        :class="scrolled ? (darkMode ? 'bg-gray-900/80 backdrop-blur-xl shadow-lg shadow-black/20' : 'bg-white/80 backdrop-blur-xl shadow-lg shadow-black/5') : (darkMode ? 'bg-gray-900/95 backdrop-blur-sm' : 'bg-white/95 backdrop-blur-sm')">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" 
               class="flex items-center gap-3 group transition-all duration-300 hover:scale-105">
                <div class="relative">
                    <!-- Animated gradient orb background -->
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-indigo-500 to-purple-600 rounded-2xl blur-xl opacity-70 group-hover:opacity-100 transition-all duration-500 animate-pulse"></div>
                    <div class="absolute inset-0 bg-gradient-to-tr from-cyan-400 via-blue-500 to-indigo-600 rounded-2xl blur-lg opacity-50 group-hover:opacity-70 transition-all duration-500 -z-10"></div>
                    
                    <!-- Main icon container with modern design -->
                    <div class="relative bg-gradient-to-br from-white via-blue-50/90 to-indigo-50/90 dark:from-gray-800 dark:via-blue-900/30 dark:to-indigo-900/30 rounded-2xl p-3 shadow-2xl shadow-blue-500/30 group-hover:shadow-blue-500/50 transition-all duration-500 border border-blue-200/50 dark:border-blue-700/50 backdrop-blur-sm group-hover:rotate-3 group-hover:scale-110">
                        <!-- Modern geometric logo icon - Structural/Engineering theme -->
                        <div class="relative w-8 h-8">
                            <!-- Animated grid pattern background -->
                            <div class="absolute inset-0 opacity-20 dark:opacity-30">
                                <svg class="w-full h-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.5">
                                    <path d="M3 3h18M3 12h18M3 21h18M3 3v18M12 3v18M21 3v18"/>
                                </svg>
                            </div>
                            <!-- Main geometric shape - represents structure/engineering -->
                            <svg class="w-full h-full relative z-10" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <!-- Modern geometric design representing structural elements -->
                                <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="url(#logoGradient1)" class="group-hover:scale-110 transition-transform duration-300"/>
                                <path d="M2 7L12 12L12 22L2 17L2 7Z" fill="url(#logoGradient2)" opacity="0.8" class="group-hover:scale-110 transition-transform duration-300"/>
                                <path d="M12 12L22 7L22 17L12 22L12 12Z" fill="url(#logoGradient3)" opacity="0.9" class="group-hover:scale-110 transition-transform duration-300"/>
                                <defs>
                                    <linearGradient id="logoGradient1" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#3b82f6;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#6366f1;stop-opacity:1" />
                                    </linearGradient>
                                    <linearGradient id="logoGradient2" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#2563eb;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#4f46e5;stop-opacity:1" />
                                    </linearGradient>
                                    <linearGradient id="logoGradient3" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#6366f1;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#8b5cf6;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <!-- Animated sparkle effect -->
                            <div class="absolute -top-1 -right-1 w-2 h-2 bg-cyan-400 rounded-full opacity-0 group-hover:opacity-100 animate-ping transition-opacity duration-300"></div>
                            <div class="absolute -bottom-1 -left-1 w-1.5 h-1.5 bg-purple-400 rounded-full opacity-0 group-hover:opacity-100 animate-ping transition-opacity duration-300" style="animation-delay: 150ms;"></div>
                        </div>
                    </div>
                </div>
                <!-- Logo text with enhanced typography -->
                <div class="flex flex-col">
                    <span class="text-xl font-black bg-gradient-to-r from-blue-600 via-indigo-600 via-purple-600 to-cyan-500 dark:from-blue-400 dark:via-indigo-400 dark:via-purple-400 dark:to-cyan-400 bg-clip-text text-transparent leading-tight group-hover:from-blue-500 group-hover:via-indigo-500 group-hover:via-purple-500 group-hover:to-cyan-400 dark:group-hover:from-blue-300 dark:group-hover:via-indigo-300 dark:group-hover:via-purple-300 dark:group-hover:to-cyan-300 transition-all duration-500 tracking-tight logo-gradient-text">
                        RPA24
                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">
                        Engineering
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation - Hidden on mobile/tablet, visible on desktop (md+) -->
            <div class="hidden md:flex items-center gap-2">
                <a href="{{ route('downloads') }}" 
                   class="nav-link relative px-4 py-2.5 text-sm font-medium text-black dark:text-gray-500 rounded-lg transition-all duration-200 hover:text-blue-600 dark:hover:text-blue-400  group">
                    <span class="relative z-10 flex items-center gap-2">
                        <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Downloads
                    </span>
                </a>
                <a href="{{ route('forum.index') }}" 
                   class="nav-link relative px-4 py-2.5 text-sm font-medium text-black dark:text-gray-500 rounded-lg transition-all duration-200 hover:text-blue-600 dark:hover:text-blue-400  group">
                    <span class="relative z-10 flex items-center gap-2">
                        <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path>
                        </svg>
                        Forum
                    </span>
                </a>
                
                <a href="{{ route('help') }}" 
                   class="nav-link relative px-4 py-2.5 text-sm font-medium text-black dark:text-gray-400 rounded-lg transition-all duration-200 hover:text-blue-600 dark:hover:text-blue-400  group">
                    <span class="relative z-10 flex items-center gap-2">
                        <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Help
                    </span>
                </a>
                <a href="{{ route('documentation') }}"
                   class="nav-link relative px-4 py-2.5 text-sm font-medium text-black dark:text-gray-400 rounded-lg transition-all duration-200 hover:text-blue-600 dark:hover:text-blue-400  group">
                    <span class="relative z-10 flex items-center gap-2">
                        <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h8M4 11h8M4 15h8" />
                        </svg>
                        Documentation
                    </span>
                </a>
            </div>

            <!-- Desktop Auth Section - Hidden on mobile/tablet, visible on desktop (md+) -->
            <div class="hidden md:flex items-center gap-3">
                <!-- Dark Mode Toggle Button -->
                <button @click="darkMode = !darkMode"
                        class="relative p-2.5 rounded-xl bg-transparent transition-all duration-300 hover:scale-110 active:scale-95 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 group hover:bg-gray-100 dark:hover:bg-gray-800"
                        title="Toggle dark mode">
                    <!-- Sun Icon (Light Mode) -->
                    <svg x-show="!darkMode" 
                         x-cloak
                         class="w-5 h-5 text-gray-900 transition-all duration-300 group-hover:rotate-180" 
                         fill="none" 
                         stroke="currentColor" 
                         viewBox="0 0 24 24"
                         stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <!-- Moon Icon (Dark Mode) -->
                    <svg x-show="darkMode" 
                         x-cloak
                         class="w-5 h-5 text-white transition-all duration-300 group-hover:rotate-12" 
                         fill="none" 
                         stroke="currentColor" 
                         viewBox="0 0 24 24"
                         stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                </button>

                @auth
                    @php $role = auth()->user()->role; @endphp

                    @if($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" 
                           class="px-4 py-2.5 text-sm font-medium text-black dark:text-gray-400 rounded-lg transition-all duration-200 hover:text-blue-600 dark:hover:text-blue-400  flex items-center gap-2 group">
                            <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Admin
                        </a>
                    @elseif($role === 'superadmin')
                        <a href="{{ route('superadmin.dashboard') }}" 
                           class="px-4 py-2.5 text-sm font-medium text-black dark:text-gray-400 rounded-lg transition-all duration-200 hover:text-blue-600 dark:hover:text-blue-400  flex items-center gap-2 group">
                            <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            Superadmin
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" 
                           class="px-4 py-2.5 text-sm font-medium text-black dark:text-gray-400 rounded-lg transition-all duration-200 hover:text-blue-600 dark:hover:text-blue-400  flex items-center gap-2 group">
                            <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Dashboard
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="px-4 py-2.5 text-sm font-medium text-red-600 rounded-lg transition-all duration-200 hover:bg-red-50 hover:text-red-700 flex items-center gap-2 group">
                            <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Log out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" 
                       class="px-4 py-2.5 text-sm font-medium text-black dark:text-gray-400 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 transition-all duration-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50/80 dark:hover:bg-gray-700/50 hover:border-blue-200 dark:hover:border-blue-600 hover:shadow-sm">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" 
                       class="relative px-6 py-2.5 text-sm font-semibold rounded-xl shadow-lg transition-all duration-300 hover:shadow-xl hover:scale-105 hover:-translate-y-0.5 active:scale-100 overflow-hidden group"
                       style="background: linear-gradient(135deg, #2563eb 0%, #3b82f6 50%, #4f46e5 100%); color: #ffffff;">
                        <span class="relative z-10 flex items-center gap-2 text-white">
                            <svg class="w-4 h-4 transition-transform group-hover:scale-110 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                            <span class="text-white font-semibold">Register</span>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button - Only visible on mobile/tablet, hidden on desktop (md+) -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" 
                    id="mobile-menu-button"
                    class="inline-flex md:hidden p-2 rounded-lg text-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 active:bg-gray-200 dark:active:bg-gray-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                <svg x-show="!mobileMenuOpen" 
                     x-cloak
                     class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="mobileMenuOpen" 
                     x-cloak
                     class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu - Only visible on mobile/tablet, hidden on desktop (md+) -->
        <div x-show="mobileMenuOpen"
             x-cloak
             @click.away="mobileMenuOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="block md:hidden border-t border-gray-200 dark:border-gray-700 py-4 space-y-2">
            <a href="{{ route('downloads') }}" 
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-black dark:text-gray-400 rounded-lg transition-all duration-200 hover:bg-blue-50 dark:hover:bg-gray-800/50 hover:text-blue-600 dark:hover:text-blue-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Downloads
            </a>
            <a href="{{ route('forum.index') }}" 
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-black dark:text-gray-400 rounded-lg transition-all duration-200 hover:bg-blue-50 dark:hover:bg-gray-800/50 hover:text-blue-600 dark:hover:text-blue-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path>
                </svg>
                Forum
            </a>
            <a href="{{ route('help') }}" 
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-black dark:text-gray-400 rounded-lg transition-all duration-200 hover:bg-blue-50 dark:hover:bg-gray-800/50 hover:text-blue-600 dark:hover:text-blue-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Help
            </a>
            <a href="{{ route('documentation') }}" 
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-black dark:text-gray-400 rounded-lg transition-all duration-200 hover:bg-blue-50 dark:hover:bg-gray-800/50 hover:text-blue-600 dark:hover:text-blue-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h8M4 11h8M4 15h8" />
                </svg>
                Documentation
            </a>
            
            <div class="border-t border-gray-200 dark:border-gray-700 pt-2 mt-2 space-y-2">
                <!-- Dark Mode Toggle Button (Mobile) -->
                <button @click="darkMode = !darkMode"
                        class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-all duration-300 mb-2 group bg-transparent hover:bg-gray-100 dark:hover:bg-gray-800">
                    <svg x-show="!darkMode" 
                         x-cloak
                         class="w-5 h-5 text-gray-900" 
                         fill="none" 
                         stroke="currentColor" 
                         viewBox="0 0 24 24"
                         stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <svg x-show="darkMode" 
                         x-cloak
                         class="w-5 h-5 text-white" 
                         fill="none" 
                         stroke="currentColor" 
                         viewBox="0 0 24 24"
                         stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                    <span class="text-gray-900 dark:text-white" x-text="darkMode ? 'Light Mode' : 'Dark Mode'"></span>
                </button>

                @auth
                    @php $role = auth()->user()->role; @endphp

                    @if($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" 
                           class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-black dark:text-gray-300 rounded-lg transition-all duration-200 hover:bg-blue-50 dark:hover:bg-gray-800/50 hover:text-blue-600 dark:hover:text-blue-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Admin Dashboard
                        </a>
                    @elseif($role === 'superadmin')
                        <a href="{{ route('superadmin.dashboard') }}" 
                           class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-black dark:text-gray-300 rounded-lg transition-all duration-200 hover:bg-blue-50 dark:hover:bg-gray-800/50 hover:text-blue-600 dark:hover:text-blue-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            Superadmin Dashboard
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" 
                           class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-black dark:text-gray-300 rounded-lg transition-all duration-200 hover:bg-blue-50 dark:hover:bg-gray-800/50 hover:text-blue-600 dark:hover:text-blue-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Dashboard
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" 
                                class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-red-600 rounded-lg transition-all duration-200 hover:bg-red-50 hover:text-red-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Log out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" 
                       class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-black dark:text-gray-300 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 transition-all duration-200 hover:bg-blue-50 dark:hover:bg-gray-700/50 hover:text-blue-600 dark:hover:text-blue-400 hover:border-blue-200 dark:hover:border-blue-600 hover:shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        Log in
                    </a>
                    <a href="{{ route('register') }}" 
                       class="relative flex items-center justify-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl shadow-lg transition-all duration-300 hover:shadow-xl hover:scale-105 active:scale-100 mt-2 overflow-hidden group"
                       style="background: linear-gradient(135deg, #2563eb 0%, #3b82f6 50%, #4f46e5 100%); color: #ffffff;">
                        <span class="relative z-10 flex items-center gap-3 text-white">
                            <svg class="w-5 h-5 transition-transform group-hover:scale-110 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                            <span class="text-white font-semibold">Register</span>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                    </a>
            @endauth
        </div>
    </div>
</nav>
</header>

<!-- Spacer to prevent content from going under fixed header -->
<div class="h-16 lg:h-20"></div>

<style>
    [x-cloak] { display: none !important; }
    
    /* Ensure mobile menu button and dropdown are hidden on desktop/tablet */
    @media (min-width: 768px) {
        /* Hide mobile menu button on desktop */
        #mobile-menu-button {
            display: none !important;
        }
        
        /* Hide mobile menu dropdown on desktop */
        [x-show="mobileMenuOpen"] {
            display: none !important;
        }
    }
    
    /* Active link indicator */
    .nav-link.active::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 6px;
        height: 6px;
        background: linear-gradient(to right,rgb(14, 20, 32),rgb(29, 41, 60));
        border-radius: 50%;
        
    }
    
    /* Modern logo animations */
    @keyframes logoFloat {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-2px) rotate(1deg); }
    }
    
    @keyframes gradientShift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    /* Apply subtle floating animation to logo */
    .group:hover .relative > div:first-child {
        animation: logoFloat 3s ease-in-out infinite;
    }
    
    /* Enhanced gradient animation for logo text */
    .logo-gradient-text {
        background-size: 200% 200%;
    }
    
    .group:hover .logo-gradient-text {
        animation: gradientShift 3s ease infinite;
    }
</style>
