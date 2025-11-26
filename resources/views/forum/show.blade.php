@extends('layouts.app')
@section('title', $post->title)

@section('content')
<div class="mb-6">
    <a href="{{ route('forum.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Forum
    </a>
</div>

<!-- Original Post -->
<article class="card mb-6">
    <div class="p-6 border-b">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-3">
                    @if($post->is_pinned)
                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6z"/>
                            </svg>
                            Pinned
                        </span>
                    @endif
                    @if($post->is_solved)
                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded-full bg-green-50 text-green-700 border border-green-200">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Solved
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>

                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="font-medium text-gray-700">{{ $post->user->name }}</span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $post->created_at->format('M j, Y \a\t g:i A') }}
                    </span>
                </div>
            </div>

            @auth
                @if(in_array(auth()->user()->role, ['admin', 'superadmin']) || $post->user_id === auth()->id())
                    <div class="flex items-center gap-2">
                        @if(in_array(auth()->user()->role, ['admin', 'superadmin']))
                            <form method="POST" action="{{ route('forum.togglePin', $post) }}" class="inline">
                                @csrf
                                <button type="submit" class="btn btn-outline text-xs" title="{{ $post->is_pinned ? 'Unpin' : 'Pin' }}">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6z"/>
                                    </svg>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('forum.toggleSolved', $post) }}" class="inline">
                                @csrf
                                <button type="submit" class="btn btn-outline text-xs" title="{{ $post->is_solved ? 'Mark Unsolved' : 'Mark Solved' }}">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </form>
                        @endif
                        @if(in_array(auth()->user()->role, ['admin', 'superadmin']) || $post->user_id === auth()->id())
                            <form method="POST" action="{{ route('forum.destroy', $post) }}" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline text-xs text-red-600 hover:bg-red-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

    <div class="p-6">
        <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap break-words">
            {{ $post->content }}
        </div>
    </div>
</article>

<!-- Replies Section -->
<div class="mb-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">
        {{ $post->replies->count() }} {{ Str::plural('Reply', $post->replies->count()) }}
    </h2>

    <div class="space-y-4">
        @forelse($post->replies as $reply)
            <article class="card p-5 {{ $reply->is_admin_response ? 'border-l-4 border-blue-600' : '' }}">
                <div class="flex items-start justify-between gap-4 mb-3">
                    <div class="flex items-center gap-3 text-sm">
                        <span class="font-medium text-gray-900">{{ $reply->user->name }}</span>
                        @if($reply->is_admin_response)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Admin
                            </span>
                        @endif
                        <span class="text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                    </div>

                    @auth
                        @if(in_array(auth()->user()->role, ['admin', 'superadmin']) || $reply->user_id === auth()->id())
                            <form method="POST" action="{{ route('forum.reply.destroy', $reply) }}" onsubmit="return confirm('Delete this reply?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>

                <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap break-words">
                    {{ $reply->content }}
                </div>
            </article>
        @empty
            <div class="card p-8 text-center text-gray-500">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <p>No replies yet. Be the first to respond!</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Reply Form -->
@auth
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Post a Reply</h3>
        <form method="POST" action="{{ route('forum.reply', $post) }}">
            @csrf
            <div class="mb-4">
                <textarea
                    name="content"
                    class="input"
                    rows="5"
                    placeholder="Write your reply..."
                    required
                    maxlength="5000"
                >{{ old('content') }}</textarea>

                {{-- field error --}}
                @error('content')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                {{-- generic form-level errors (like rate limiting) --}}
                @if ($errors->has('error'))
                    <p class="text-sm text-red-600 mt-1">{{ $errors->first('error') }}</p>
                @endif
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary">Post Reply</button>
            </div>
        </form>
    </div>
@else
    <div class="card p-8 text-center">
        <p class="text-gray-600 mb-4">You must be logged in to post a reply</p>
        <a href="{{ route('login') }}" class="btn btn-primary">Log In</a>
    </div>
@endauth
@pushonce('scripts') {{-- helper to prevent duplicate insertion if your layouts use stack/push; harmless if not --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    // If server returned validation errors for the reply content or a form-level error, focus the reply textarea and scroll it into view.
    @if ($errors->has('content') || $errors->has('error') || session('error'))
        const replyEl = document.querySelector('form[action*="{{ route('forum.reply', $post) }}"] textarea[name="content"]');
        if (replyEl) {
            // give a tiny delay to allow layout settle
            setTimeout(() => {
                try {
                    replyEl.scrollIntoView({ block: 'center', behavior: 'smooth' });
                    replyEl.focus({ preventScroll: true });
                } catch (e) {
                    try { replyEl.focus(); } catch (e) {}
                }
            }, 80);
        }
    @endif
});
</script>
@endpushonce
@endsection