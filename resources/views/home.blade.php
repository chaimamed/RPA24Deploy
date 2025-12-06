@extends('layouts.app')
@section('title','Home')

@section('content')
<!-- Hero Section - Technical Engineering Application -->
<section class="relative overflow-hidden bg-gradient-to-br from-[#0A0E1A] via-[#0B0F19] to-black text-white min-h-[90vh] flex items-center">
    <!-- Animated Background Grid Pattern -->
    <div class="absolute inset-0 opacity-20 dark:opacity-10">
        <div class="absolute inset-0" style="background-image: linear-gradient(rgba(59, 130, 246, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(59, 130, 246, 0.1) 1px, transparent 1px); background-size: 50px 50px;"></div>
    </div>
    
    <!-- Animated Gradient Orbs -->
    <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-blue-600/20 blur-3xl animate-pulse"></div>
    <div class="absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-indigo-500/15 blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
    
    <!-- Technical Overlay Pattern -->
    <div class="absolute inset-0 opacity-5">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)" />
        </svg>
    </div>

    <!-- Engineering Icons - Structural Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <!-- Structural Grid Pattern (Top Left) -->
        <div class="absolute top-20 left-10 opacity-10 hidden lg:block">
            <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Grid Lines -->
                <line x1="0" y1="0" x2="120" y2="0" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="0" y1="40" x2="120" y2="40" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="0" y1="80" x2="120" y2="80" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="0" y1="120" x2="120" y2="120" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="0" y1="0" x2="0" y2="120" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="40" y1="0" x2="40" y2="120" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="80" y1="0" x2="80" y2="120" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="120" y1="0" x2="120" y2="120" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <!-- Nodes -->
                <circle cx="40" cy="40" r="3" fill="currentColor" class="text-cyan-400"/>
                <circle cx="80" cy="40" r="3" fill="currentColor" class="text-cyan-400"/>
                <circle cx="40" cy="80" r="3" fill="currentColor" class="text-cyan-400"/>
                <circle cx="80" cy="80" r="3" fill="currentColor" class="text-cyan-400"/>
            </svg>
        </div>

        <!-- Beam/Column Structure (Top Right) -->
        <div class="absolute top-16 right-16 opacity-10 hidden lg:block">
            <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Vertical Column -->
                <rect x="45" y="10" width="10" height="80" fill="currentColor" class="text-indigo-400"/>
                <!-- Horizontal Beams -->
                <rect x="20" y="30" width="50" height="8" fill="currentColor" class="text-blue-400"/>
                <rect x="20" y="50" width="50" height="8" fill="currentColor" class="text-blue-400"/>
                <rect x="20" y="70" width="50" height="8" fill="currentColor" class="text-blue-400"/>
                <!-- Connection Nodes -->
                <circle cx="25" cy="34" r="4" fill="currentColor" class="text-cyan-400"/>
                <circle cx="25" cy="54" r="4" fill="currentColor" class="text-cyan-400"/>
                <circle cx="25" cy="74" r="4" fill="currentColor" class="text-cyan-400"/>
                <circle cx="50" cy="34" r="4" fill="currentColor" class="text-cyan-400"/>
                <circle cx="50" cy="54" r="4" fill="currentColor" class="text-cyan-400"/>
                <circle cx="50" cy="74" r="4" fill="currentColor" class="text-cyan-400"/>
            </svg>
        </div>

        <!-- Robot Structural Analysis Icon (Bottom Left) -->
        <div class="absolute bottom-20 left-12 opacity-10 hidden lg:block">
            <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Analysis Grid -->
                <rect x="10" y="10" width="60" height="60" stroke="currentColor" stroke-width="1.5" class="text-blue-400" fill="none"/>
                <line x1="10" y1="30" x2="70" y2="30" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="10" y1="50" x2="70" y2="50" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="30" y1="10" x2="30" y2="70" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="50" y1="10" x2="50" y2="70" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <!-- Force Vectors -->
                <path d="M40 20 L45 15 M40 20 L35 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="text-cyan-400"/>
                <path d="M60 40 L65 35 M60 40 L55 35" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="text-cyan-400"/>
                <path d="M40 60 L45 65 M40 60 L35 65" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="text-cyan-400"/>
            </svg>
        </div>

        <!-- Autodesk-inspired Geometric Pattern (Bottom Right) -->
        <div class="absolute bottom-16 right-12 opacity-10 hidden lg:block">
            <svg width="90" height="90" viewBox="0 0 90 90" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Geometric Structure -->
                <polygon points="45,10 75,30 75,60 45,80 15,60 15,30" stroke="currentColor" stroke-width="2" fill="none" class="text-indigo-400"/>
                <polygon points="45,25 60,35 60,55 45,65 30,55 30,35" stroke="currentColor" stroke-width="1.5" fill="none" class="text-blue-400"/>
                <circle cx="45" cy="45" r="8" stroke="currentColor" stroke-width="2" fill="none" class="text-cyan-400"/>
                <!-- Connection Lines -->
                <line x1="45" y1="10" x2="45" y2="25" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="75" y1="30" x2="60" y2="35" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                <line x1="75" y1="60" x2="60" y2="55" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
            </svg>
        </div>
    </div>

    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 xl:px-12 py-2 sm:py-6 lg:py-4">
        <div class="grid items-center gap-8 lg:gap-12 xl:gap-16 lg:grid-cols-2">
            <!-- Left Column: Content -->
            <div class="relative z-10 space-y-6 sm:space-y-8 text-center lg:text-left">
                <!-- Badge -->
                <div class="flex justify-center lg:justify-start">
                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-500/30 bg-gradient-to-r from-blue-500/10 via-indigo-500/10 to-purple-500/10 px-4 py-2 text-xs sm:text-sm uppercase tracking-wider text-blue-300 backdrop-blur-sm shadow-lg shadow-blue-500/20">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                        </span>
                        <span class="font-semibold">Engineering · Productivity · Innovation</span>
                    </span>
                </div>

                <!-- Main Heading -->
                <h1 class="sm:text-xl md:text-2xl lg:text-4xl font-extrabold leading-tight tracking-tight">
                    <span class="block text-white mb-2">Advanced Engineering</span>
                    <span class="block bg-gradient-to-r from-blue-400 via-cyan-400 to-indigo-400 bg-clip-text text-transparent animate-gradient">
                        Software Solutions
                    </span>
                    <span class="block text-white mt-2 text-xl sm:text-xl md:text-xl lg:text-2xl">That Transform Workflows</span>
                </h1>

                <!-- Description -->
                <p class="text-base sm:text-md  text-gray-300 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Precision-built tools engineered to eliminate manual processes, accelerate project delivery, and empower engineering teams with 
                    <span class="font-semibold text-blue-300">cutting-edge automation</span>. 
                    Experience the power of <span class="font-semibold text-cyan-300">Integrator</span> and <span class="font-semibold text-indigo-300">Analyzer</span>.
                </p>

                <!-- Technical Features Pills -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-2 sm:gap-3 pt-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/5 border border-white/10 text-xs sm:text-sm text-gray-300 backdrop-blur-sm">
                        <!-- BIM/Revit Icon -->
                        <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 8h16M4 12h16M4 16h8"/>
                        </svg>
                        BIM Integration
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/5 border border-white/10 text-xs sm:text-sm text-gray-300 backdrop-blur-sm">
                        <!-- Robot Structural Analysis Icon -->
                        <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3l18 18M3 21V3h18"/>
                        </svg>
                        Real-time Processing
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/5 border border-white/10 text-xs sm:text-sm text-gray-300 backdrop-blur-sm">
                        <!-- Structural Analysis Icon -->
                        <svg class="w-4 h-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h8M12 8v8"/>
                        </svg>
                        Enterprise Security
                    </span>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 sm:gap-4 pt-4">
                    <a href="#products"
                       class="group relative inline-flex items-center justify-center overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 px-6 sm:px-8 py-3.5 sm:py-4 text-sm sm:text-base font-bold text-white shadow-2xl shadow-blue-900/30 transition-all duration-300 hover:scale-105 hover:shadow-blue-900/50 focus:outline-none focus:ring-4 focus:ring-blue-500/50 w-full sm:w-auto">
                        <span class="absolute inset-0 bg-gradient-to-r from-white/30 via-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></span>
                        <span class="relative z-10 flex items-center gap-2">
                            <span>Explore Products</span>
                            <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </span>
                    </a>
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center justify-center rounded-xl border-2 border-white/20 bg-white/5 backdrop-blur-sm px-6 sm:px-8 py-3.5 sm:py-4 text-sm sm:text-base font-semibold text-white transition-all duration-300 hover:bg-white/10 hover:border-white/30 hover:scale-105 focus:outline-none focus:ring-4 focus:ring-white/20 w-full sm:w-auto">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        View Dashboard
                    </a>
                </div>

                <!-- Stats Row -->
                <div class="grid grid-cols-3 gap-4 sm:gap-6 pt-6 sm:pt-8 border-t border-white/10">
                    <div class="text-center lg:text-left">
                        <div class="text-2xl sm:text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">320+</div>
                        <div class="text-xs sm:text-sm text-gray-400 mt-1">Projects Delivered</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl sm:text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">18hrs</div>
                        <div class="text-xs sm:text-sm text-gray-400 mt-1">Weekly Savings</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl sm:text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">99.9%</div>
                        <div class="text-xs sm:text-sm text-gray-400 mt-1">Uptime</div>
                    </div>
                </div>

                <!-- Software Integration Showcase -->
                <div class="pt-6 sm:pt-8 border-t border-white/10">
                    <p class="text-xs sm:text-sm text-gray-400 mb-3 text-center lg:text-left uppercase tracking-wider">Integrated with</p>
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 sm:gap-6">
                        <!-- Autodesk Integration -->
                        <div class="group flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-blue-400/30 transition-all duration-300 backdrop-blur-sm">
                            <!-- Autodesk-inspired Icon -->
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-blue-400 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v8M8 12h8"/>
                            </svg>
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-white">Autodesk</p>
                                <p class="text-[10px] sm:text-xs text-gray-400">Revit · Inventor</p>
                            </div>
                        </div>

                        <!-- Robot Structural Analysis Integration -->
                        <div class="group flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-cyan-400/30 transition-all duration-300 backdrop-blur-sm">
                            <!-- Robot Structural Analysis Icon -->
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-cyan-400 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="2" fill="none"/>
                                <line x1="3" y1="9" x2="21" y2="9" stroke-width="1.5"/>
                                <line x1="3" y1="15" x2="21" y2="15" stroke-width="1.5"/>
                                <line x1="9" y1="3" x2="9" y2="21" stroke-width="1.5"/>
                                <line x1="15" y1="3" x2="15" y2="21" stroke-width="1.5"/>
                                <circle cx="9" cy="9" r="1.5" fill="currentColor"/>
                                <circle cx="15" cy="9" r="1.5" fill="currentColor"/>
                                <circle cx="9" cy="15" r="1.5" fill="currentColor"/>
                                <circle cx="15" cy="15" r="1.5" fill="currentColor"/>
                                <path d="M6 12h12M12 6v12" stroke-width="1" stroke-linecap="round"/>
                            </svg>
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-white">Robot</p>
                                <p class="text-[10px] sm:text-xs text-gray-400">Structural Analysis</p>
                            </div>
                        </div>

                        <!-- BIM Integration Icon -->
                        <div class="group flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-indigo-400/30 transition-all duration-300 backdrop-blur-sm">
                            <!-- BIM/3D Model Icon -->
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-indigo-400 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v18M3 12h18"/>
                            </svg>
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-white">BIM</p>
                                <p class="text-[10px] sm:text-xs text-gray-400">3D Modeling</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Visual -->
            <div class="relative z-10 w-full">
                <div class="relative" style="perspective: 1200px;">
                    <!-- Main Image Container with Enhanced 3D Effect -->
                    <div class="group relative top-[-100px]  overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900/50 via-slate-800/40 to-slate-900/50 shadow-[0_25px_60px_rgba(4,9,21,0.8)] transition-all duration-700 hover:shadow-[0_40px_100px_rgba(59,130,246,0.3)]"
                         style="transform-style: preserve-3d;">
                        <!-- Animated Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/30 via-indigo-500/20 to-cyan-400/20 blur-3xl transition-opacity duration-700 group-hover:opacity-100 opacity-70"></div>
                        
                        <!-- Technical Grid Overlay -->
                        <div class="absolute inset-0 opacity-10">
                            <div class="h-full w-full" style="background-image: linear-gradient(rgba(59, 130, 246, 0.3) 1px, transparent 1px), linear-gradient(90deg, rgba(59, 130, 246, 0.3) 1px, transparent 1px); background-size: 30px 30px;"></div>
                        </div>

                        <!-- Engineering Icons Overlay -->
                        <div class="absolute inset-0 opacity-5 pointer-events-none z-5">
                            <!-- Structural Analysis Diagram (Top Left Corner) -->
                            <div class="absolute top-4 left-4">
                                <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="5" y="5" width="50" height="50" stroke="currentColor" stroke-width="1" class="text-blue-400"/>
                                    <line x1="5" y1="20" x2="55" y2="20" stroke="currentColor" stroke-width="0.5" class="text-blue-400"/>
                                    <line x1="5" y1="35" x2="55" y2="35" stroke="currentColor" stroke-width="0.5" class="text-blue-400"/>
                                    <line x1="5" y1="50" x2="55" y2="50" stroke="currentColor" stroke-width="0.5" class="text-blue-400"/>
                                    <line x1="20" y1="5" x2="20" y2="55" stroke="currentColor" stroke-width="0.5" class="text-blue-400"/>
                                    <line x1="35" y1="5" x2="35" y2="55" stroke="currentColor" stroke-width="0.5" class="text-blue-400"/>
                                    <circle cx="20" cy="20" r="2" fill="currentColor" class="text-cyan-400"/>
                                    <circle cx="35" cy="20" r="2" fill="currentColor" class="text-cyan-400"/>
                                    <circle cx="20" cy="35" r="2" fill="currentColor" class="text-cyan-400"/>
                                    <circle cx="35" cy="35" r="2" fill="currentColor" class="text-cyan-400"/>
                                </svg>
                            </div>

                            <!-- Beam Structure (Top Right Corner) -->
                            <div class="absolute top-4 right-4">
                                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="20" y="5" width="10" height="40" fill="currentColor" class="text-indigo-400" opacity="0.6"/>
                                    <rect x="5" y="15" width="30" height="5" fill="currentColor" class="text-blue-400" opacity="0.6"/>
                                    <rect x="5" y="25" width="30" height="5" fill="currentColor" class="text-blue-400" opacity="0.6"/>
                                    <rect x="5" y="35" width="30" height="5" fill="currentColor" class="text-blue-400" opacity="0.6"/>
                                </svg>
                            </div>

                            <!-- Robot Analysis Symbol (Bottom Left Corner) -->
                            <div class="absolute bottom-4 left-4">
                                <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="22.5" cy="22.5" r="18" stroke="currentColor" stroke-width="1.5" class="text-cyan-400"/>
                                    <path d="M15 15 L30 15 M15 22.5 L30 22.5 M15 30 L30 30" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" class="text-blue-400"/>
                                    <path d="M22.5 10 L22.5 35" stroke="currentColor" stroke-width="1.5" class="text-indigo-400"/>
                                    <circle cx="22.5" cy="22.5" r="3" fill="currentColor" class="text-cyan-400"/>
                                </svg>
                            </div>

                            <!-- Autodesk Geometric Pattern (Bottom Right Corner) -->
                            <div class="absolute bottom-4 right-4">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <polygon points="20,5 32,12 32,28 20,35 8,28 8,12" stroke="currentColor" stroke-width="1.5" fill="none" class="text-indigo-400"/>
                                    <polygon points="20,12 26,16 26,24 20,28 14,24 14,16" stroke="currentColor" stroke-width="1" fill="none" class="text-blue-400"/>
                                    <circle cx="20" cy="20" r="3" stroke="currentColor" stroke-width="1.5" fill="none" class="text-cyan-400"/>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Image with 3D Animation -->
                        <div class="relative z-10 overflow-hidden rounded-3xl flex items-center justify-center max-h-[100px] sm:min-h-[250px] md:min-h-[450px] lg:min-h-[300px]"
                             style="transform-style: preserve-3d;">
                            <img
                                src="{{ asset('media/hero.png') }}"
                                alt="Engineering software interface"
                                class="w-[90%] sm:w-[85%] h-auto object-contain object-center select-none transition-transform duration-700 ease-out group-hover:scale-110 mx-auto"
                                style="transform: translateZ(50px);"
                                loading="eager"
                                id="hero-image-3d"
                            >
                        </div>
                        
                       
                    </div>


                    
                    <!-- Floating Technical Badge - Top Left -->
                    <div class="absolute -left-4 sm:-left-6 -top-30 sm:-top-40 hidden md:flex flex-col gap-1 rounded-2xl border border-white/20 bg-gradient-to-br from-white/15 to-white/5 px-4 sm:px-5 py-3 sm:py-4 text-left backdrop-blur-xl shadow-2xl z-50 transition-all duration-500 hover:scale-105 hover:shadow-blue-500/40"
                         style="transform: translateZ(100px); animation: floatBadge 4s ease-in-out infinite;">
                        <div class="flex items-center gap-2 mb-1">
                            <!-- Revit/BIM Icon -->
                            <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z"/>
                            </svg>
                            <p class="text-xs uppercase tracking-wider text-blue-300 font-bold">Active Projects</p>
                        </div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white">320+</p>
                        <span class="text-xs text-blue-200/80">This Quarter</span>
                    </div>


                    <!-- Floating Technical Badge - Top Right -->
                    <div class="absolute -right-4 sm:-right-6 -top-20 sm:-top-40 hidden md:flex items-center gap-3 rounded-2xl border border-white/20 bg-gradient-to-br from-white/15 to-white/5 px-4 sm:px-5 py-3 sm:py-4 backdrop-blur-xl shadow-2xl z-50 transition-all duration-500 hover:scale-105 hover:shadow-indigo-500/40"
                         style="transform: translateZ(100px); animation: floatBadge 4s ease-in-out infinite 2s;">
                        <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg sm:text-xl shadow-lg relative overflow-hidden">
                            <!-- Robot Structural Analysis Icon Inside -->
                            <svg class="absolute w-6 h-6 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span class="relative z-10">24</span>
                        </div>
                        <div>
                            <p class="text-xs text-slate-300 font-medium">Avg. Time Saved</p>
                            <p class="text-base sm:text-lg font-bold text-white">18 hrs/week</p>
                        </div>
                    </div>



                    <!-- Floating Technical Badge - Bottom Right -->
                    <div class="absolute -right-4 sm:-right-6 -bottom-4 sm:-bottom-0 hidden lg:flex items-center gap-2 rounded-xl border border-white/20 bg-gradient-to-br from-white/10 to-white/5 px-3 sm:px-4 py-2 sm:py-3 backdrop-blur-xl shadow-xl z-50 transition-all duration-500 hover:scale-105"
                         style="animation: floatBadge 4s ease-in-out infinite 1s;">
                        <!-- Structural Analysis Performance Icon -->
                        <svg class="w-5 h-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4"/>
                        </svg>
                        <div>
                            <p class="text-xs text-cyan-300 font-semibold">Performance</p>
                            <p class="text-sm font-bold text-white">99.9%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        @keyframes floatBadge {
            0%, 100% {
                transform: translateY(0px) translateZ(100px);
            }
            50% {
                transform: translateY(-12px) translateZ(100px);
            }
        }

        @keyframes animate-gradient {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        .animate-gradient {
            background-size: 200% 200%;
            animation: animate-gradient 3s ease infinite;
        }

        #hero-image-3d {
            will-change: transform;
        }

        @media (min-width: 768px) {
            .group:hover #hero-image-3d {
                transform: translateZ(50px) scale(1.08);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            section {
                min-height: auto;
                padding-top: 2rem;
                padding-bottom: 2rem;
            }
        }
    </style>

    <!-- Enhanced 3D Parallax Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('[style*="perspective: 1200px"]');
            const image = document.getElementById('hero-image-3d');
            
            if (container && image) {
                let isHovering = false;
                
                container.addEventListener('mouseenter', function() {
                    isHovering = true;
                });
                
                container.addEventListener('mouseleave', function() {
                    isHovering = false;
                    image.style.transform = 'translateZ(50px) rotateX(0deg) rotateY(0deg) scale(1)';
                });
                
                container.addEventListener('mousemove', function(e) {
                    if (!isHovering) return;
                    
                    const rect = container.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    
                    const rotateX = (y - centerY) / 25;
                    const rotateY = (centerX - x) / 25;
                    
                    image.style.transform = `translateZ(50px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.08)`;
                });
            }
        });
    </script>
</section>

<!-- CompareDemo Section -->
<section class="relative px-20 overflow-hidden bg-gradient-to-b from-[#0B0F19] via-black to-[#0B0F19] text-white py-20">
    <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-purple-600/20 blur-3xl"></div>
    <div class="absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-indigo-500/10 blur-3xl"></div>
    
    <div class="relative w-full px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs uppercase tracking-wider text-purple-300">
                Visual Comparison · Interactive Demo
            </span>
            <h2 class="mt-5 text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-white">
                See the Difference
            </h2>
            <p class="mt-4 max-w-2xl mx-auto text-base text-gray-300">
                Compare before and after to see how our software transforms your workflow
            </p>
        </div>

        <div class="max-w-4xl mx-auto">
            <div 
                x-data="{ 
                    sliderPosition: 50,
                    isDragging: false,
                    container: null,
                    init() {
                        this.container = this.$el;
                        // Auto-animate slider on load
                        setTimeout(() => {
                            let pos = 0;
                            const interval = setInterval(() => {
                                pos += 0.5;
                                if (pos <= 50) {
                                    this.sliderPosition = pos;
                                } else {
                                    clearInterval(interval);
                                    // Reverse animation
                                    setTimeout(() => {
                                        const reverseInterval = setInterval(() => {
                                            pos -= 0.5;
                                            if (pos >= 0) {
                                                this.sliderPosition = pos;
                                            } else {
                                                clearInterval(reverseInterval);
                                            }
                                        }, 20);
                                    }, 1000);
                                }
                            }, 20);
                        }, 500);
                    },
                    handleMouseDown() {
                        this.isDragging = true;
                        const moveHandler = (e) => this.handleMouseMove(e);
                        const upHandler = () => this.handleMouseUp();
                        document.addEventListener('mousemove', moveHandler);
                        document.addEventListener('mouseup', upHandler);
                        this._moveHandler = moveHandler;
                        this._upHandler = upHandler;
                    },
                    handleMouseMove(e) {
                        if (!this.isDragging || !this.container) return;
                        const rect = this.container.getBoundingClientRect();
                        const x = e.clientX - rect.left;
                        const percentage = (x / rect.width) * 100;
                        this.sliderPosition = Math.max(0, Math.min(100, percentage));
                    },
                    handleMouseUp() {
                        this.isDragging = false;
                        if (this._moveHandler) {
                            document.removeEventListener('mousemove', this._moveHandler);
                            document.removeEventListener('mouseup', this._upHandler);
                        }
                    },
                    handleTouchStart() {
                        this.isDragging = true;
                        const moveHandler = (e) => this.handleTouchMove(e);
                        const endHandler = () => this.handleTouchEnd();
                        document.addEventListener('touchmove', moveHandler, { passive: false });
                        document.addEventListener('touchend', endHandler);
                        this._touchMoveHandler = moveHandler;
                        this._touchEndHandler = endHandler;
                    },
                    handleTouchMove(e) {
                        if (!this.isDragging || !this.container) return;
                        e.preventDefault();
                        const rect = this.container.getBoundingClientRect();
                        const x = e.touches[0].clientX - rect.left;
                        const percentage = (x / rect.width) * 100;
                        this.sliderPosition = Math.max(0, Math.min(100, percentage));
                    },
                    handleTouchEnd() {
                        this.isDragging = false;
                        if (this._touchMoveHandler) {
                            document.removeEventListener('touchmove', this._touchMoveHandler);
                            document.removeEventListener('touchend', this._touchEndHandler);
                        }
                    }
                }"
                class="compare-container relative group overflow-hidden rounded-[2rem] border border-white/10 bg-gradient-to-br from-slate-900/40 via-slate-800/30 to-slate-900/40 shadow-[0_25px_60px_rgba(4,9,21,0.65)] transition-all duration-500 hover:shadow-[0_35px_80px_rgba(4,9,21,0.85)]"
            >
                <!-- Background gradient overlay -->
                <div class="absolute inset-0 bg-gradient-to-tr from-purple-600/20 via-indigo-500/10 to-cyan-400/10 blur-3xl transition-opacity duration-500 group-hover:opacity-80"></div>
                
                <!-- Before Image (Left) -->
                <div class="relative w-full h-[400px] md:h-[500px] lg:h-[600px] overflow-hidden">
                    <img 
                        src="{{ asset('media/image4.png') }}" 
                        alt="Before - Traditional workflow"
                        class="absolute inset-0 w-full h-full object-cover"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/20 to-black/60"></div>
                    <div class="absolute top-4 left-4 px-4 py-2 rounded-lg bg-black/60 backdrop-blur-sm border border-white/20">
                        <span class="text-sm font-semibold text-white">Before</span>
                    </div>
                </div>

                <!-- After Image (Right) - Clipped -->
                <div 
                    class="absolute inset-0 w-full h-full overflow-hidden"
                    :style="`clip-path: inset(0 0 0 ${100 - sliderPosition}%);`"
                >
                    <img 
                        src="{{ asset('media/image5.png') }}" 
                        alt="After - Optimized workflow"
                        class="absolute inset-0 w-full h-full object-cover"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/20 to-black/60"></div>
                    <div class="absolute top-4 right-4 px-4 py-2 rounded-lg bg-black/60 backdrop-blur-sm border border-white/20">
                        <span class="text-sm font-semibold text-white">After</span>
                    </div>
                </div>

                <!-- Slider Handle -->
                <div 
                    class="absolute top-0 bottom-0 w-1 bg-white cursor-ew-resize z-20 transition-all duration-300 hover:w-1.5 touch-none"
                    :style="`left: ${sliderPosition}%`"
                    @mousedown="handleMouseDown()"
                    @touchstart="handleTouchStart()"
                >
                    <div class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-0.5 bg-white/50"></div>
                    <!-- Slider Button -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white shadow-2xl border-2 border-purple-500 flex items-center justify-center cursor-grab active:cursor-grabbing transition-transform duration-300 hover:scale-110">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/>
                        </svg>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 px-4 py-2 rounded-lg bg-black/60 backdrop-blur-sm border border-white/20 z-30">
                    <p class="text-xs text-white/80 text-center">
                        <span class="hidden md:inline">Drag the slider or move your mouse to compare</span>
                        <span class="md:hidden">Swipe to compare</span>
                    </p>
                </div>
            </div>

            <!-- Feature highlights below comparison -->
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm transition-all duration-300 hover:bg-white/10 hover:scale-105">
                    <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-purple-500/20 blur-2xl transition-all duration-500 group-hover:bg-purple-500/30"></div>
                    <div class="relative z-10">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500/20 to-indigo-500/20 mb-4">
                            <svg class="w-6 h-6 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Faster Processing</h3>
                        <p class="text-sm text-gray-300">Reduce calculation time by up to 60% with optimized algorithms</p>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm transition-all duration-300 hover:bg-white/10 hover:scale-105">
                    <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-indigo-500/20 blur-2xl transition-all duration-500 group-hover:bg-indigo-500/30"></div>
                    <div class="relative z-10">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500/20 to-blue-500/20 mb-4">
                            <svg class="w-6 h-6 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Better Accuracy</h3>
                        <p class="text-sm text-gray-300">Advanced validation ensures code-compliant results every time</p>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm transition-all duration-300 hover:bg-white/10 hover:scale-105">
                    <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-cyan-500/20 blur-2xl transition-all duration-500 group-hover:bg-cyan-500/30"></div>
                    <div class="relative z-10">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 mb-4">
                            <svg class="w-6 h-6 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Streamlined Workflow</h3>
                        <p class="text-sm text-gray-300">Intuitive interface reduces manual work and errors</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How it works Section -->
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
<section class="relative w-full px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-24 overflow-hidden bg-gradient-to-b from-gray-50 via-white to-gray-50 dark:from-[#0B0F19] dark:via-black dark:to-[#0B0F19]">
    
    <!-- Background Pattern -->
    <div class="absolute inset-0 z-0 opacity-40 dark:opacity-20 pointer-events-none" style="background-image: radial-gradient(rgba(99,102,241,0.15) 1px, transparent 1px); background-size: 30px 30px;"></div>
    
    <!-- Gradient Orbs -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-500/10 dark:bg-blue-500/20 rounded-full blur-3xl -z-10"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/10 dark:bg-purple-500/20 rounded-full blur-3xl -z-10"></div>

    <div class="relative z-10 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12 sm:mb-16 lg:mb-20 px-4">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-blue-500/30 bg-blue-500/10 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 text-sm font-semibold mb-6">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                </svg>
                Engineering Excellence
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-extrabold tracking-tight bg-gradient-to-r from-blue-600 via-indigo-700 to-purple-600 dark:from-blue-400 dark:via-indigo-300 dark:to-purple-400 bg-clip-text text-transparent leading-tight">
                Professional Desktop Software & Powerful Features
            </h2>
            <p class="mt-4 sm:mt-6 text-base sm:text-lg lg:text-xl text-gray-600 dark:text-gray-300 max-w-4xl mx-auto leading-relaxed">
                Our suite integrates seamlessly with Robot Structural Analysis, offering essential features and a secure, high-performance desktop experience for civil engineering professionals.
            </p>
        </div>

        @php
            $cards = [
                [
                    'title' => 'Load Combination Manager',
                    'description' => 'Create and manage complex load combinations with automatic code compliance checking for ACI, Eurocode, and national standards.',
                    'technical' => ['ACI 318-19 Compliant', 'Eurocode EN 1990', 'Real-time Validation', 'Unlimited Combinations'],
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>',
                    'media_type' => 'svg',
                    'media_svg' => '<svg viewBox="0 0 200 120" class="w-full h-full"><rect x="10" y="30" width="60" height="60" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-400"/><circle cx="25" cy="50" r="3" fill="currentColor" class="text-blue-500"/><circle cx="55" cy="70" r="3" fill="currentColor" class="text-indigo-500"/><path d="M25 50 L55 70" stroke="currentColor" stroke-width="1.5" class="text-purple-400"/><text x="100" y="45" font-family="monospace" font-size="10" fill="currentColor" class="text-gray-600 dark:text-gray-400">Load 1: 1.2D + 1.6L</text><text x="100" y="60" font-family="monospace" font-size="10" fill="currentColor" class="text-gray-600 dark:text-gray-400">Load 2: 1.35D + 1.5L</text><text x="100" y="75" font-family="monospace" font-size="10" fill="currentColor" class="text-gray-600 dark:text-gray-400">Load 3: 0.9D + 1.5W</text></svg>',
                    'variant' => 'feature',
                ],
                [
                    'title' => 'Real-time Validation',
                    'description' => 'Instant error detection and validation to ensure calculations meet code requirements with detailed diagnostic feedback.',
                    'technical' => ['Code Compliance Check', 'Error Detection', 'Warning System', 'Calculation Audit'],
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                    'media_type' => 'svg',
                    'media_svg' => '<svg viewBox="0 0 200 120" class="w-full h-full"><rect x="20" y="20" width="160" height="80" rx="4" fill="none" stroke="currentColor" stroke-width="2" class="text-green-400"/><circle cx="40" cy="40" r="8" fill="currentColor" class="text-green-500"/><path d="M35 40 L38 43 L45 36" stroke="white" stroke-width="2" stroke-linecap="round" fill="none"/><text x="60" y="45" font-family="monospace" font-size="12" fill="currentColor" class="text-gray-700 dark:text-gray-300 font-semibold">Validation Passed</text><rect x="30" y="60" width="140" height="2" fill="currentColor" class="text-green-400 opacity-50"/><text x="35" y="80" font-family="monospace" font-size="9" fill="currentColor" class="text-gray-500 dark:text-gray-400">✓ All checks passed | Code: EN 1990</text></svg>',
                    'variant' => 'feature',
                ],
                [
                    'title' => 'Data Export & Import',
                    'description' => 'Seamless bidirectional data transfer between Robot Structural Analysis and Excel, CSV, or custom formats.',
                    'technical' => ['Excel Integration', 'CSV Support', 'Custom Formats', 'Batch Processing'],
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>',
                    'media_type' => 'image',
                    'media_path' => asset('media/image3.png'),
                    'variant' => 'feature',
                ],
                [
                    'title' => 'Advanced Calculations',
                    'description' => 'Perform complex structural calculations with precision and reliability using state-of-the-art algorithms.',
                    'technical' => ['Finite Element Analysis', 'Non-linear Analysis', 'Dynamic Analysis', 'Multi-threaded Processing'],
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>',
                    'media_type' => 'svg',
                    'media_svg' => '<svg viewBox="0 0 200 120" class="w-full h-full"><path d="M20 100 L40 80 L60 90 L80 50 L100 70 L120 40 L140 60 L160 30 L180 50" stroke="currentColor" stroke-width="2" fill="none" class="text-blue-500"/><circle cx="40" cy="80" r="3" fill="currentColor" class="text-indigo-500"/><circle cx="80" cy="50" r="3" fill="currentColor" class="text-purple-500"/><circle cx="120" cy="40" r="3" fill="currentColor" class="text-blue-500"/><text x="30" y="25" font-family="monospace" font-size="10" fill="currentColor" class="text-gray-600 dark:text-gray-400">Stress Analysis</text><rect x="25" y="105" width="150" height="8" rx="2" fill="currentColor" class="text-indigo-300 opacity-30"/></svg>',
                    'variant' => 'feature',
                ],
                [
                    'title' => 'Report Generation',
                    'description' => 'Generate professional PDF reports and documentation with customizable templates and branding.',
                    'technical' => ['PDF Export', 'Custom Templates', 'Auto-numbering', 'Multi-language Support'],
                    'icon' => '<svg class="h-6 w-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 1 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
                    'media_type' => 'image',
                    'media_path' => asset('media/image4.png'),
                    'variant' => 'feature',
                ],
            ];
        @endphp
        
        <!-- Modern Animated Slider -->
        <div 
            x-data="{ 
                currentIndex: 0,
                totalCards: {{ count(array_filter($cards, fn($card) => $card['variant'] === 'feature')) }},
                cardsPerView: 1,
                autoplayInterval: null,
                touchStartX: 0,
                touchEndX: 0,
                isAutoplay: true,
                init() {
                    this.updateCardsPerView();
                    window.addEventListener('resize', () => {
                        this.updateCardsPerView();
                    });
                    if (this.isAutoplay) {
                        this.startAutoplay();
                    }
                },
                updateCardsPerView() {
                    const width = window.innerWidth;
                    const oldCardsPerView = this.cardsPerView;
                    
                    if (width >= 1024) {
                        this.cardsPerView = 3;
                    } else if (width >= 768) {
                        this.cardsPerView = 2;
                    } else {
                        this.cardsPerView = 1;
                    }
                    
                    // Adjust currentIndex when cardsPerView changes
                    if (oldCardsPerView !== this.cardsPerView) {
                        const maxIndex = this.maxIndex;
                        if (this.currentIndex > maxIndex) {
                            this.currentIndex = maxIndex;
                        }
                    }
                },
                get maxIndex() {
                    return Math.max(0, this.totalCards - this.cardsPerView);
                },
                get totalSlides() {
                    return Math.ceil(this.totalCards / this.cardsPerView);
                },
                getCurrentSlideIndex() {
                    return Math.floor(this.currentIndex / this.cardsPerView);
                },
                nextSlide() {
                    if (this.currentIndex < this.maxIndex) {
                        this.currentIndex++;
                    } else {
                        this.currentIndex = 0; // Loop back to start
                    }
                    this.resetAutoplay();
                },
                prevSlide() {
                    if (this.currentIndex > 0) {
                        this.currentIndex--;
                    } else {
                        this.currentIndex = this.maxIndex; // Loop to end
                    }
                    this.resetAutoplay();
                },
                goToSlide(slideIndex) {
                    this.currentIndex = Math.min(slideIndex * this.cardsPerView, this.maxIndex);
                    this.resetAutoplay();
                },
                startAutoplay() {
                    if (this.autoplayInterval) {
                        clearInterval(this.autoplayInterval);
                    }
                    this.autoplayInterval = setInterval(() => {
                        if (this.currentIndex < this.maxIndex) {
                            this.currentIndex++;
                        } else {
                            this.currentIndex = 0;
                        }
                    }, 5000); // 5 seconds
                },
                stopAutoplay() {
                    if (this.autoplayInterval) {
                        clearInterval(this.autoplayInterval);
                        this.autoplayInterval = null;
                    }
                },
                resetAutoplay() {
                    this.stopAutoplay();
                    if (this.isAutoplay) {
                        setTimeout(() => this.startAutoplay(), 3000);
                    }
                },
                handleTouchStart(e) {
                    this.touchStartX = e.touches[0].clientX;
                },
                handleTouchEnd(e) {
                    this.touchEndX = e.changedTouches[0].clientX;
                    this.handleSwipe();
                },
                handleSwipe() {
                    const swipeThreshold = 50;
                    const diff = this.touchStartX - this.touchEndX;
                    
                    if (Math.abs(diff) > swipeThreshold) {
                        if (diff > 0) {
                            this.nextSlide();
                        } else {
                            this.prevSlide();
                        }
                    }
                }
            }"
            @mouseenter.stop="stopAutoplay()"
            @mouseleave="if (isAutoplay) startAutoplay()"
            @touchstart="handleTouchStart($event)"
            @touchend="handleTouchEnd($event)"
            class="relative"
        >
            <!-- Slider Container -->
            <div class="relative overflow-hidden rounded-2xl lg:rounded-3xl">
                <div 
                    class="flex transition-transform duration-700 ease-out"
                    :style="`transform: translateX(-${currentIndex * (100 / cardsPerView)}%)`"
                    style="will-change: transform;"
                >
                    @foreach($cards as $index => $card)
                        @if($card['variant'] === 'feature')
                            <div 
                                class="card-slide flex-shrink-0 px-3 sm:px-4"
                                :style="`width: ${100 / cardsPerView}%`"
                                style="min-width: 0;"
                            >
                                <article class="group relative flex flex-col h-full overflow-hidden rounded-2xl lg:rounded-3xl border border-gray-200/80 dark:border-white/10 bg-white/90 dark:bg-gray-900/90 backdrop-blur-xl shadow-lg dark:shadow-2xl transition-all duration-500 hover:shadow-2xl dark:hover:shadow-indigo-500/20 hover:scale-[1.02] hover:border-indigo-300 dark:hover:border-indigo-600">
                                    <!-- Top Gradient Bar -->
                                    <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600"></div>
                                    
                                    <!-- Hover Glow Effect -->
                                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none">
                                        <div class="absolute -right-12 -bottom-12 h-48 w-48 rounded-full bg-blue-100/50 dark:bg-blue-500/10 blur-3xl"></div>
                                        <div class="absolute -left-12 -top-12 h-32 w-32 rounded-full bg-purple-100/50 dark:bg-purple-500/10 blur-3xl"></div>
                                    </div>

                                    <div class="relative z-10 flex flex-col h-full p-5 sm:p-6 lg:p-8">
                                        <!-- Icon and Header -->
                                        <div class="flex items-start justify-between mb-4">
                                            <div class="inline-flex h-12 w-12 lg:h-14 lg:w-14 items-center justify-center rounded-xl lg:rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-700/50 dark:to-indigo-700/50 shadow-md ring-1 ring-blue-500/20 dark:ring-blue-400/20 group-hover:scale-110 transition-transform duration-300">
                                                {!! $card['icon'] !!}
                                            </div>
                                            <span class="px-2.5 py-1 text-xs font-semibold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 rounded-full">Tech</span>
                                        </div>

                                        <!-- Title and Description -->
                                        <div class="mb-4 sm:mb-6">
                                            <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 dark:text-white mb-2 sm:mb-3 leading-tight">
                                                {{ $card['title'] }}
                                            </h3>
                                            <p class="text-sm sm:text-base text-gray-600 dark:text-gray-400 leading-relaxed">
                                                {{ $card['description'] }}
                                            </p>
                                        </div>

                                        <!-- Media Section (SVG or Image) -->
                                        <div class="mb-4 sm:mb-6 rounded-xl lg:rounded-2xl overflow-hidden bg-gray-50 dark:bg-gray-800/50 border border-gray-200/50 dark:border-gray-700/50 p-3 sm:p-4 lg:p-6 group-hover:border-indigo-300 dark:group-hover:border-indigo-700 transition-colors duration-300">
                                            @if(isset($card['media_type']) && $card['media_type'] === 'svg' && isset($card['media_svg']))
                                                <div class="w-full h-28 sm:h-32 lg:h-40 text-gray-700 dark:text-gray-300">
                                                    {!! $card['media_svg'] !!}
                                                </div>
                                            @elseif(isset($card['media_type']) && $card['media_type'] === 'image' && isset($card['media_path']))
                                                <div class="w-full h-28 sm:h-32 lg:h-40 rounded-lg overflow-hidden bg-white dark:bg-gray-900">
                                                    <img 
                                                        src="{{ $card['media_path'] }}" 
                                                        alt="{{ $card['title'] }}"
                                                        class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105"
                                                        loading="lazy"
                                                    />
                                                </div>
                                            @else
                                                <!-- Fallback Engineering SVG -->
                                                <div class="w-full h-28 sm:h-32 lg:h-40 text-gray-700 dark:text-gray-300">
                                                    <svg viewBox="0 0 200 120" class="w-full h-full">
                                                        <rect x="20" y="20" width="160" height="80" rx="4" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-400"/>
                                                        <path d="M40 60 L80 40 L120 60 L160 40" stroke="currentColor" stroke-width="2" fill="none" class="text-indigo-500"/>
                                                        <circle cx="80" cy="40" r="4" fill="currentColor" class="text-purple-500"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Technical Specifications -->
                                        @if(isset($card['technical']) && is_array($card['technical']))
                                            <div class="mb-4 sm:mb-6 space-y-2">
                                                <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2 sm:mb-3">Technical Specs</h4>
                                                <div class="flex flex-wrap gap-1.5 sm:gap-2">
                                                    @foreach(array_slice($card['technical'], 0, 4) as $spec)
                                                        <span class="inline-flex items-center px-2 sm:px-3 py-1 sm:py-1.5 rounded-lg text-xs font-medium bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                                                            <svg class="w-3 h-3 mr-1 sm:mr-1.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                            </svg>
                                                            <span class="whitespace-nowrap">{{ $spec }}</span>
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Footer CTA -->
                                        <div class="mt-auto pt-3 sm:pt-4 border-t border-gray-200 dark:border-gray-700">
                                            <div class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-indigo-600 dark:text-indigo-400 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors duration-300 cursor-pointer">
                                                <span class="uppercase tracking-wider">Explore</span>
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Navigation Arrows -->
            <button 
                @click="prevSlide()"
                :disabled="totalCards <= cardsPerView"
                class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 z-20 p-2 sm:p-3 lg:p-4 bg-white/90 dark:bg-gray-800/90 backdrop-blur-md rounded-full shadow-xl border border-gray-200/50 dark:border-gray-700/50 text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 hover:bg-white dark:hover:bg-gray-800 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-300 hover:scale-110 active:scale-95"
                aria-label="Previous slide"
            >
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            
            <button 
                @click="nextSlide()"
                :disabled="totalCards <= cardsPerView"
                class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 z-20 p-2 sm:p-3 lg:p-4 bg-white/90 dark:bg-gray-800/90 backdrop-blur-md rounded-full shadow-xl border border-gray-200/50 dark:border-gray-700/50 text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 hover:bg-white dark:hover:bg-gray-800 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-300 hover:scale-110 active:scale-95"
                aria-label="Next slide"
            >
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- Dot Indicators -->
            <div class="flex justify-center items-center gap-2 sm:gap-3 mt-6 sm:mt-8">
                <template x-for="(slide, index) in Array.from({length: totalSlides})" :key="index">
                    <button 
                        @click="goToSlide(index)"
                        class="relative transition-all duration-300 focus:outline-none group"
                        :aria-label="`Go to slide ${index + 1}`"
                    >
                        <div 
                            class="h-2 sm:h-2.5 rounded-full transition-all duration-300"
                            :class="getCurrentSlideIndex() === index
                                ? 'w-6 sm:w-8 bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg shadow-indigo-500/50' 
                                : 'w-2 sm:w-2.5 bg-gray-300 dark:bg-gray-700 group-hover:bg-gray-400 dark:group-hover:bg-gray-600'"
                        ></div>
                    </button>
                </template>
            </div>
        </div>

        <!-- Call to Action Section -->
        <div class="mt-16 lg:mt-20 text-center px-4">
            <div class="inline-block rounded-2xl lg:rounded-3xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 p-0.5">
                <div class="rounded-2xl lg:rounded-3xl bg-white dark:bg-gray-900 px-6 lg:px-12 py-8 lg:py-12">
                    <h3 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white mb-4">
                        Ready to Enhance Your Engineering Workflow?
                    </h3>
                    <p class="text-base lg:text-lg text-gray-600 dark:text-gray-400 mb-6 max-w-2xl mx-auto">
                        Experience the power of seamless integration with Robot Structural Analysis and streamline your structural engineering processes.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="{{ route('downloads') }}" 
                           class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Download Now
                        </a>
                       
                    </div>
                </div>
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
<section id="versions" class="relative w-full bg-slate-50 dark:bg-[#0B1120] mt-28 py-20 overflow-hidden">
    <!-- Technical Grid Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_800px_at_100%_200px,rgba(59,130,246,0.1),transparent)]"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header with Engineering Aesthetic -->
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-8 mb-16">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-blue-100/50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 text-blue-700 dark:text-blue-300 text-xs font-mono tracking-widest uppercase mb-4">
                    <span class="w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400 animate-pulse"></span>
                    System Changelog
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-slate-900 dark:text-white tracking-tight font-display">
                    Engineering <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400">Release Hub</span>
                </h2>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl">
                    Track the evolution of our structural analysis tools. Built for precision, optimized for <span class="font-semibold text-slate-900 dark:text-slate-200">Autodesk Robot Structural Analysis</span> workflows.
                </p>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="{{ route('downloads') }}" class="group relative inline-flex items-center gap-3 px-6 py-3 bg-slate-900 dark:bg-white text-white dark:text-slate-900 rounded-lg font-semibold transition-all hover:shadow-[0_0_20px_rgba(0,0,0,0.2)] dark:hover:shadow-[0_0_20px_rgba(255,255,255,0.2)]">
                    <span>View Build History</span>
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-8">
            
            <!-- Main Highlight: Latest Stable Release (Blueprint Style) -->
            <div class="lg:col-span-7">
                <div class="relative h-full rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden group">
                    <!-- Decorative Technical Elements -->
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="text-slate-900 dark:text-white">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </div>
                    
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 via-transparent to-transparent dark:from-blue-900/10 pointer-events-none"></div>

                    <div class="relative p-8 sm:p-10 flex flex-col h-full">
                        <div class="flex items-center justify-between mb-8">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-xs font-mono font-semibold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Stable Release
                            </div>
                            <span class="text-slate-400 dark:text-slate-500 font-mono text-sm">Build 2025.10.02</span>
                        </div>

                        <div class="mb-8">
                            <h3 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">RPA24 Integrator <span class="text-blue-600 dark:text-blue-400">v2.4.0</span></h3>
                            <p class="text-slate-600 dark:text-slate-400">
                                Major update focusing on solver efficiency and adaptive spectrum analysis.
                            </p>
                        </div>

                        <!-- Technical Specs / Features -->
                        <div class="grid sm:grid-cols-2 gap-6 mb-10">
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-slate-900 dark:text-slate-200 text-sm">Multi-Core Solver</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">2x faster load combinations processing pipeline.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-slate-900 dark:text-slate-200 text-sm">Code Validation</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Real-time adaptive spectrum presets.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-purple-600 dark:text-purple-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-slate-900 dark:text-slate-200 text-sm">Smart Reporting</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Branded export themes & validation reports.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto flex flex-wrap gap-4">
                            <a href="{{ route('downloads') }}" class="flex-1 sm:flex-none inline-flex justify-center items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors shadow-lg shadow-blue-500/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download v2.4.0
                            </a>
                            <a href="{{ route('forum.index') }}" class="flex-1 sm:flex-none inline-flex justify-center items-center gap-2 px-5 py-2.5 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg font-medium transition-colors">
                                Release Notes
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Secondary Column: Beta & Roadmap -->
            <div class="lg:col-span-5 space-y-6">
                
                <!-- Beta Card -->
                <div class="group relative rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 p-6 transition-all hover:border-amber-400/50 dark:hover:border-amber-500/50">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="font-bold text-slate-900 dark:text-white">Analyzer Beta</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-700/50">v1.8.2</span>
                            </div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Released Dec 08, 2024</p>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                        </div>
                    </div>
                    <ul class="space-y-2 mb-4">
                        <li class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                            <span class="w-1 h-1 rounded-full bg-amber-500"></span>
                            Scenario snapshots + diff viewer
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                            <span class="w-1 h-1 rounded-full bg-amber-500"></span>
                            Dynamic chart presets
                        </li>
                    </ul>
                    <a href="{{ route('downloads') }}" class="text-sm font-semibold text-amber-600 dark:text-amber-400 hover:underline inline-flex items-center gap-1">
                        Try Beta Version <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Roadmap / Future -->
                <div class="relative rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-6 bg-slate-50/50 dark:bg-slate-900/30">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-slate-900 dark:text-white">Roadmap: Q1 2026</h3>
                        <span class="text-xs font-mono text-slate-500">v1.9.0</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded bg-slate-200 dark:bg-slate-800 flex items-center justify-center text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-900 dark:text-slate-200">Advanced Automation</p>
                                <p class="text-xs text-slate-500">Scripting interface for batch processing</p>
                            </div>
                        </div>
                    </div>
                    <button class="mt-4 w-full py-2 text-xs font-semibold uppercase tracking-wider text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 border-t border-slate-200 dark:border-slate-700 transition-colors">
                        View Full Roadmap
                    </button>
                </div>
            </div>
        </div>

        <!-- Timeline / History Table -->
        <div class="mt-12 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 dark:text-white">Release History</h3>
                <div class="flex gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 dark:bg-slate-800/50">
                        <tr>
                            <th class="px-6 py-3 font-medium">Version</th>
                            <th class="px-6 py-3 font-medium">Product</th>
                            <th class="px-6 py-3 font-medium">Release Date</th>
                            <th class="px-6 py-3 font-medium">Key Highlights</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @php
                            $history = [
                                ['v2.4.0', 'Integrator', 'Oct 02, 2025', 'Adaptive spectrum presets', 'Stable'],
                                ['v2.1.0', 'Integrator', 'Apr 15, 2025', 'Load library refactor', 'Stable'],
                                ['v1.8.2', 'Analyzer', 'Dec 08, 2024', 'Scenario snapshots', 'Beta'],
                                ['v1.5.0', 'Analyzer', 'Jul 19, 2024', 'Model scrubber', 'Legacy'],
                            ];
                        @endphp
                        @foreach($history as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4 font-mono font-medium text-slate-900 dark:text-white">{{ $item[0] }}</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $item[1] }}</td>
                            <td class="px-6 py-4 text-slate-500 dark:text-slate-400">{{ $item[2] }}</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $item[3] }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $item[4] === 'Stable' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400' : 
                                       ($item[4] === 'Beta' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400' : 
                                       'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-400') }}">
                                    {{ $item[4] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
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

