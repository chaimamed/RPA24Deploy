@extends('layouts.app')
@section('title', 'Community Forum')

@section('header', 'Community Forum')
@section('subheader', 'Ask questions, share solutions, and get help from our community')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <span class="chip">{{ $posts->total() }} {{ Str::plural('post', $posts->total()) }}</span>
    </div>
    @auth
        <button onclick="openCreateModal()" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Post
        </button>
    @endauth
</div>

<div class="space-y-4">
    @forelse($posts as $post)
        <article class="card p-5 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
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

                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                        <a href="{{ route('forum.show', $post) }}" class="hover:text-blue-600 transition">
                            {{ $post->title }}
                        </a>
                    </h3>

                    <p class="text-sm text-gray-600 line-clamp-2 mb-3">
                        {{ Str::limit($post->content, 200) }}
                    </p>

                    <div class="flex items-center gap-4 text-xs text-gray-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            {{ $post->user->name }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $post->created_at->diffForHumans() }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            {{ $post->replies->count() }} {{ Str::plural('reply', $post->replies->count()) }}
                        </span>
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="card p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <p class="text-gray-500 mb-4">No posts yet. Be the first to start a discussion!</p>
            @auth
                <button onclick="openCreateModal()" class="btn btn-primary">Create First Post</button>
            @endauth
        </div>
    @endforelse
</div>

@if($posts->hasPages())
    <div class="mt-6">
        {{ $posts->links() }}
    </div>
@endif

@auth
<!-- Create Post Modal -->
<div id="createModal" class="modal hidden">
    <div class="modal-backdrop" onclick="closeCreateModal()"></div>
    <div class="modal-card">
        <div class="modal-head">
            <h3 class="text-lg font-semibold">Create New Post</h3>
            <button onclick="closeCreateModal()" class="modal-x">&times;</button>
        </div>
        <form method="POST" action="{{ route('forum.store') }}">
            @csrf
            <div class="modal-body space-y-4">
                <div>
                    <label class="label">Title</label>
                    <input
                        type="text"
                        name="title"
                        class="input"
                        placeholder="Brief summary of your question"
                        required
                        maxlength="255"
                        value="{{ old('title') }}"
                    >
                    @error('title')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label">Description</label>
                    <textarea
                        name="content"
                        class="input"
                        rows="6"
                        placeholder="Provide details about your problem..."
                        required
                        maxlength="5000"
                    >{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    {{-- generic form-level errors such as rate limit returning withErrors(['error' => '...']) --}}
                    @if ($errors->has('error'))
                        <p class="text-sm text-red-600 mt-1">{{ $errors->first('error') }}</p>
                    @endif

                    <p class="help mt-1">Be specific and include any relevant details</p>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeCreateModal()" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Post</button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
}

function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
}

// If there are validation errors (or a form-level error), open the create modal automatically
// Note: Laravel's validation errors are available in $errors; we check server-side and call the JS.
@if ($errors->any())
    // Wait until DOM is ready (in case modal element rendered later)
    document.addEventListener('DOMContentLoaded', function () {
        openCreateModal();
        // optionally, focus the first invalid input:
        const firstInvalid = document.querySelector('.input:invalid, .text-sm.text-red-600');
        if (firstInvalid && firstInvalid.focus) {
            try { firstInvalid.focus(); } catch (e) {}
        }
    });
@endif

// Also, if you returned with a named session error (rare here because you used withErrors),
// you can auto-open on session('error') as well:
@if (session('error'))
    document.addEventListener('DOMContentLoaded', function () {
        openCreateModal();
    });
@endif
</script>
@endauth
@endsection