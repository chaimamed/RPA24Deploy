@extends('layouts.app')
@section('title', $post->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
<!-- Back Navigation -->
<div class="mb-6 sm:mb-8">
    <a href="{{ route('forum.index') }}" class="group inline-flex items-center gap-2.5 px-4 sm:px-5 py-2.5 sm:py-3 text-sm sm:text-base font-semibold text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 rounded-xl hover:bg-blue-50/80 dark:hover:bg-blue-900/20 transition-all duration-300 hover:shadow-md border border-transparent hover:border-blue-200 dark:hover:border-blue-800">
        <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        <span>Back to Forum</span>
    </a>
</div>

<!-- Original Post -->
<article class="relative overflow-hidden rounded-2xl bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border border-gray-200/60 dark:border-gray-700/60 shadow-xl hover:shadow-2xl transition-all duration-500 mb-8 sm:mb-10">
    <!-- Gradient accent bar -->
    @if($post->is_pinned || $post->is_solved)
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r {{ $post->is_pinned ? 'from-amber-500 via-orange-500 to-yellow-500' : 'from-emerald-500 via-teal-500 to-cyan-500' }}"></div>
    @endif
    
    <!-- Decorative background -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-blue-500/5 via-purple-500/5 to-pink-500/5 rounded-full blur-3xl"></div>
    
    <div class="relative">
        <!-- Header Section -->
        <div class="p-5 sm:p-6 lg:p-8 border-b border-gray-200/60 dark:border-gray-700/60">
            <div class="flex flex-col lg:flex-row items-start justify-between gap-4 sm:gap-5 mb-5 sm:mb-6">
                <div class="flex-1 min-w-0 w-full">
                    <!-- Badges -->
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-4 sm:mb-5">
                        @if($post->is_pinned)
                            <span class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-bold rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-lg shadow-amber-500/40 hover:shadow-xl transition-shadow">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6z"/>
                                </svg>
                                Pinned
                            </span>
                        @endif
                        @if($post->is_solved)
                            <span class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-bold rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-lg shadow-emerald-500/40 hover:shadow-xl transition-shadow">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                Solved
                            </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="text-xl sm:text-2xl lg:text-3xl xl:text-4xl font-bold text-gray-900 dark:text-white mb-4 sm:mb-5 leading-tight break-words">{{ $post->title }}</h1>

                    <!-- Author & Meta -->
                    <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                        <div class="flex items-center gap-3 sm:gap-4">
                            <div class="relative group">
                                <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl blur-md opacity-50 group-hover:opacity-75 transition-opacity"></div>
                                <div class="relative w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-600 flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform duration-300">
                                    <span class="text-lg sm:text-xl font-bold text-white">{{ strtoupper(substr($post->user->name, 0, 1)) }}</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">{{ $post->user->name }}</p>
                                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 flex items-center gap-1.5 mt-0.5">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $post->created_at->format('M j, Y \a\t g:i A') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Actions -->
                @auth
                    @if(in_array(auth()->user()->role, ['admin', 'superadmin']) || $post->user_id === auth()->id())
                        <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0 flex-wrap">
                            @if(in_array(auth()->user()->role, ['admin', 'superadmin']))
                                <form method="POST" action="{{ route('forum.togglePin', $post) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2.5 sm:p-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/80 dark:bg-gray-700/80 backdrop-blur-sm text-gray-700 dark:text-gray-300 hover:bg-amber-50 dark:hover:bg-amber-900/20 hover:border-amber-300 dark:hover:border-amber-700 hover:text-amber-700 dark:hover:text-amber-400 transition-all duration-300 hover:scale-110 active:scale-95 shadow-sm hover:shadow-md" title="{{ $post->is_pinned ? 'Unpin' : 'Pin' }}">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6z"/>
                                        </svg>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('forum.toggleSolved', $post) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2.5 sm:p-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white/80 dark:bg-gray-700/80 backdrop-blur-sm text-gray-700 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 hover:border-emerald-300 dark:hover:border-emerald-700 hover:text-emerald-700 dark:hover:text-emerald-400 transition-all duration-300 hover:scale-110 active:scale-95 shadow-sm hover:shadow-md" title="{{ $post->is_solved ? 'Mark Unsolved' : 'Mark Solved' }}">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                            @if(in_array(auth()->user()->role, ['admin', 'superadmin']) || $post->user_id === auth()->id())
                                <form method="POST" action="{{ route('forum.destroy', $post) }}" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 sm:p-3 rounded-xl border border-red-300 dark:border-red-800 bg-white/80 dark:bg-gray-700/80 backdrop-blur-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 hover:border-red-400 dark:hover:border-red-700 transition-all duration-300 hover:scale-110 active:scale-95 shadow-sm hover:shadow-md">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                @endauth
            </div>
        </div>

        <!-- Content Section -->
        <div class="p-5 sm:p-6 lg:p-8">
            <div class="prose prose-sm sm:prose-base lg:prose-lg dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 whitespace-pre-wrap break-words leading-relaxed">
                {{ $post->content }}
            </div>
        </div>
    </div>
</article>

<!-- Replies Section -->
<div class="mb-8 sm:mb-10">
    <div class="flex items-center justify-between mb-6 sm:mb-8">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="p-2.5 sm:p-3 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 shadow-lg shadow-blue-500/30">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white">
                {{ $post->replies->count() }} {{ Str::plural('Reply', $post->replies->count()) }}
            </h2>
        </div>
    </div>

    <div class="space-y-4 sm:space-y-5">
        @forelse($post->replies as $reply)
            <article class="group relative overflow-hidden rounded-2xl bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border border-gray-200/60 dark:border-gray-700/60 shadow-md hover:shadow-xl transition-all duration-500 hover:-translate-y-1 {{ $reply->is_admin_response ? 'border-l-4 border-l-blue-600 dark:border-l-blue-500 shadow-lg shadow-blue-500/20' : '' }}">
                @if($reply->is_admin_response)
                    <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                @endif
                
                <div class="relative p-5 sm:p-6 lg:p-7">
                    <div class="flex items-start gap-4 sm:gap-5 mb-4 sm:mb-5">
                        <!-- User Avatar -->
                        <div class="flex-shrink-0">
                            <div class="relative group/avatar">
                                <div class="absolute inset-0 bg-gradient-to-br {{ $reply->is_admin_response ? 'from-blue-500 to-indigo-600' : 'from-gray-400 to-gray-600' }} rounded-xl blur-md opacity-50 group-hover/avatar:opacity-75 transition-opacity"></div>
                                <div class="relative w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-gradient-to-br {{ $reply->is_admin_response ? 'from-blue-500 via-indigo-600 to-purple-600' : 'from-gray-400 to-gray-600' }} flex items-center justify-center shadow-lg {{ $reply->is_admin_response ? 'shadow-blue-500/30' : 'shadow-gray-500/30' }} group-hover/avatar:scale-110 transition-transform duration-300">
                                    <span class="text-base sm:text-lg font-bold text-white">{{ strtoupper(substr($reply->user->name, 0, 1)) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Reply Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3 mb-3 sm:mb-4">
                                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                    <span class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">{{ $reply->user->name }}</span>
                                    @if($reply->is_admin_response)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 sm:py-1.5 text-xs sm:text-sm font-bold rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow-md shadow-blue-500/30">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Admin
                                        </span>
                                    @endif
                                    <span class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $reply->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                @auth
                                    @if(in_array(auth()->user()->role, ['admin', 'superadmin']) || $reply->user_id === auth()->id())
                                        <form method="POST" action="{{ route('forum.reply.destroy', $reply) }}" onsubmit="return confirm('Delete this reply?')" class="flex-shrink-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 sm:p-2.5 rounded-lg text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-all duration-300 hover:scale-110 active:scale-95">
                                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>

                            <div class="prose prose-sm sm:prose-base dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 whitespace-pre-wrap break-words leading-relaxed">
                                {{ $reply->content }}
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="relative overflow-hidden rounded-2xl bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border-2 border-dashed border-gray-300 dark:border-gray-700 p-8 sm:p-12 lg:p-16 text-center">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 via-purple-50/50 to-pink-50/50 dark:from-blue-900/10 dark:via-purple-900/10 dark:to-pink-900/10"></div>
                <div class="relative">
                    <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-900/30 dark:to-purple-900/30 mb-4 sm:mb-6">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 dark:text-white mb-2 sm:mb-3">No replies yet</h3>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-gray-400">Be the first to respond and help solve this question!</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Reply Form -->
@auth
    <div class="relative overflow-hidden rounded-2xl bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border border-gray-200/60 dark:border-gray-700/60 shadow-xl hover:shadow-2xl transition-all duration-500">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-blue-500/5 via-purple-500/5 to-pink-500/5 rounded-full blur-3xl"></div>
        <div class="relative p-5 sm:p-6 lg:p-8">
            <div class="flex items-center gap-3 sm:gap-4 mb-5 sm:mb-6">
                <div class="p-2.5 sm:p-3 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 shadow-lg shadow-blue-500/30">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 dark:text-white">Post a Reply</h3>
            </div>
            <form method="POST" action="{{ route('forum.reply', $post) }}">
                @csrf
                <div class="mb-5 sm:mb-6">
                    <textarea name="content" class="input focus:ring-2 focus:ring-blue-500 focus:border-blue-500 min-h-[140px] sm:min-h-[160px] resize-none dark:bg-gray-800/50 border-gray-300 dark:border-gray-600 rounded-xl px-4 py-3 text-sm sm:text-base transition-all duration-200" rows="6" placeholder="Write your reply here... Be helpful and constructive!" required maxlength="5000"></textarea>
                    <p class="help mt-2 sm:mt-3 flex items-center gap-1.5 text-xs sm:text-sm text-gray-500 dark:text-gray-400">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Your reply will be visible to all community members
                    </p>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="group relative inline-flex items-center gap-2 sm:gap-3 px-6 sm:px-8 py-2.5 sm:py-3 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:from-blue-700 hover:via-indigo-700 hover:to-purple-700 text-white text-sm sm:text-base font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 transition-all duration-300 hover:scale-105 active:scale-100 overflow-hidden">
                        <span class="relative z-10 flex items-center gap-2">
                            <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span>Post Reply</span>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                    </button>
                </div>
            </form>
        </div>
    </div>
@else
    <div class="relative overflow-hidden rounded-2xl bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border-2 border-dashed border-gray-300 dark:border-gray-700 p-8 sm:p-12 lg:p-16 text-center">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 via-purple-50/50 to-pink-50/50 dark:from-blue-900/10 dark:via-purple-900/10 dark:to-pink-900/10"></div>
        <div class="relative">
            <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-900/30 dark:to-purple-900/30 mb-4 sm:mb-6">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 dark:text-white mb-2 sm:mb-3">Login Required</h3>
            <p class="text-sm sm:text-base text-gray-600 dark:text-gray-400 mb-5 sm:mb-6">You must be logged in to post a reply</p>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 sm:gap-3 px-6 sm:px-8 py-3 sm:py-3.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:from-blue-700 hover:via-indigo-700 hover:to-purple-700 text-white text-sm sm:text-base font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 transition-all duration-300 hover:scale-105 active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Log In
            </a>
        </div>
    </div>
@endauth
</div>

<style>
    /* Enhanced prose styling */
    .prose {
        color: inherit;
    }
    
    .prose p {
        margin-top: 1em;
        margin-bottom: 1em;
    }
    
    .prose p:first-child {
        margin-top: 0;
    }
    
    .prose p:last-child {
        margin-bottom: 0;
    }
    
    /* Smooth animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    article {
        animation: fadeIn 0.5s ease-out forwards;
    }
    
    /* Stagger animation for replies */
    .space-y-4 > article:nth-child(1),
    .space-y-5 > article:nth-child(1) {
        animation-delay: 0.1s;
    }
    
    .space-y-4 > article:nth-child(2),
    .space-y-5 > article:nth-child(2) {
        animation-delay: 0.2s;
    }
    
    .space-y-4 > article:nth-child(3),
    .space-y-5 > article:nth-child(3) {
        animation-delay: 0.3s;
    }
    
    .space-y-4 > article:nth-child(n+4),
    .space-y-5 > article:nth-child(n+4) {
        animation-delay: 0.4s;
    }
    
    /* Smooth scroll behavior */
    html {
        scroll-behavior: smooth;
    }
    
    /* Focus improvements */
    button:focus-visible,
    textarea:focus-visible,
    input:focus-visible {
        outline: 2px solid #3b82f6;
        outline-offset: 2px;
        border-radius: 0.5rem;
    }
</style>
@endsection
