@extends('layouts.app')
@section('title', 'Community Forum')

@section('header', 'Community Forum')
@section('subheader', 'Ask questions, share solutions, and get help from our community')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-10">
<!-- Hero Stats Section -->
<div class="mb-8 sm:mb-10 lg:mb-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6">
        <div class="group relative overflow-hidden rounded-2xl bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl p-5 sm:p-6 lg:p-7 border border-gray-200/60 dark:border-gray-700/60 shadow-lg hover:shadow-2xl transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 via-indigo-500/10 to-purple-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            <div class="absolute top-0 right-0 w-32 h-32 sm:w-40 sm:h-40 bg-gradient-to-br from-blue-400/20 to-purple-400/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="p-2.5 sm:p-3 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 shadow-lg shadow-blue-500/40 flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs sm:text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Total Posts</p>
                        <p class="text-2xl sm:text-3xl lg:text-4xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent" id="totalPosts">0</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="group relative overflow-hidden rounded-2xl bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl p-5 sm:p-6 lg:p-7 border border-gray-200/60 dark:border-gray-700/60 shadow-lg hover:shadow-2xl transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 via-teal-500/10 to-cyan-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            <div class="absolute top-0 right-0 w-32 h-32 sm:w-40 sm:h-40 bg-gradient-to-br from-emerald-400/20 to-cyan-400/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="p-2.5 sm:p-3 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 shadow-lg shadow-emerald-500/40 flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs sm:text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Solved</p>
                        <p class="text-2xl sm:text-3xl lg:text-4xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-400 dark:to-teal-400 bg-clip-text text-transparent" id="solvedPosts">0</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="group relative overflow-hidden rounded-2xl bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl p-5 sm:p-6 lg:p-7 border border-gray-200/60 dark:border-gray-700/60 shadow-lg hover:shadow-2xl transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1 sm:col-span-2 lg:col-span-1">
            <div class="absolute inset-0 bg-gradient-to-br from-amber-500/10 via-orange-500/10 to-yellow-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            <div class="absolute top-0 right-0 w-32 h-32 sm:w-40 sm:h-40 bg-gradient-to-br from-amber-400/20 to-yellow-400/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="p-2.5 sm:p-3 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 shadow-lg shadow-amber-500/40 flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs sm:text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Pinned</p>
                        <p class="text-2xl sm:text-3xl lg:text-4xl font-bold bg-gradient-to-r from-amber-600 to-orange-600 dark:from-amber-400 dark:to-orange-400 bg-clip-text text-transparent" id="pinnedPosts">0</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Bar -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 sm:gap-5 mb-8 sm:mb-10">
    <div class="flex items-center gap-3 sm:gap-4 w-full sm:w-auto">
        <div class="relative group flex-1 sm:flex-none">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 rounded-xl blur-lg opacity-30 group-hover:opacity-40 transition-opacity duration-300"></div>
            <span class="relative inline-flex items-center gap-2 sm:gap-2.5 px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border border-gray-200/60 dark:border-gray-700/60 shadow-md hover:shadow-lg w-full sm:w-auto justify-center sm:justify-start transition-all duration-300">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="text-sm sm:text-base font-bold text-gray-900 dark:text-white truncate" id="postCount">0 Posts</span>
            </span>
        </div>
    </div>
</div>

<!-- Posts Container -->
<div id="postsContainer" class="space-y-4 sm:space-y-5 lg:space-y-6">
    <!-- Posts will be dynamically loaded here -->
</div>

<!-- Empty State -->
<div id="emptyState" class="relative overflow-hidden rounded-2xl bg-white dark:bg-gray-800 border-2 border-dashed border-gray-300 dark:border-gray-700 p-12 sm:p-16 text-center hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 via-purple-50/50 to-pink-50/50 dark:from-blue-900/10 dark:via-purple-900/10 dark:to-pink-900/10"></div>
    <div class="relative">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-900/30 dark:to-purple-900/30 mb-6">
            <svg class="w-10 h-10 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">No posts yet</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-6 max-w-md mx-auto">Be the first to start a discussion and help build our community!</p>
        <button onclick="openCreateModal()" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:from-blue-700 hover:via-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 transition-all duration-300 hover:scale-105">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Create First Post
        </button>
    </div>
</div>

</div>

<!-- Floating Action Button (FAB) -->
<button 
    onclick="openCreateModal()" 
    class="fixed bottom-6 right-6 sm:bottom-8 sm:right-8 z-40 flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:from-blue-700 hover:via-indigo-700 hover:to-purple-700 text-white shadow-2xl hover:shadow-blue-500/50 border-2 border-white/20 dark:border-gray-800/20 transition-all duration-300 hover:scale-110 active:scale-95 group"
    aria-label="Create New Post">
    <!-- Plus Icon -->
    <svg class="w-7 h-7 sm:w-8 sm:h-8 transition-transform duration-300 group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
    </svg>
    <!-- Ripple effect -->
    <span class="absolute inset-0 rounded-full bg-white/20 animate-ping opacity-0 group-hover:opacity-100"></span>
</button>

<!-- Enhanced Create Post Modal -->
<div id="createModal" class="modal hidden">
    <div class="modal-backdrop opacity-0 transition-opacity duration-300" id="modalBackdrop" onclick="closeCreateModal()"></div>
    <div class="modal-card max-w-3xl w-full mx-4 transform transition-all duration-300 scale-95 opacity-0" id="modalCard">
        <!-- Modal Header with Gradient -->
        <div class="modal-head bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white relative overflow-hidden">
            <!-- Animated background pattern -->
            <div class="absolute inset-0 opacity-20">
                <div class="absolute top-0 left-0 w-full h-full animate-pulse" style="background-image: radial-gradient(circle, rgba(255,255,255,0.15) 1px, transparent 1px); background-size: 24px 24px;"></div>
            </div>
            <!-- Gradient overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-white/10 via-transparent to-transparent"></div>
            <div class="relative flex items-center justify-between gap-4 p-5 sm:p-6">
                <div class="flex items-center gap-3 sm:gap-4 min-w-0 flex-1">
                    <div class="p-2.5 sm:p-3 rounded-xl bg-white/20 backdrop-blur-md shadow-lg flex-shrink-0">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-lg sm:text-2xl font-bold truncate">Create New Post</h3>
                        <p class="text-xs sm:text-sm text-white/90 mt-1 hidden sm:block">Share your question with the community</p>
                    </div>
                </div>
                <button onclick="closeCreateModal()" class="p-2 rounded-lg hover:bg-white/20 transition-colors duration-200 flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Modal Body -->
        <form id="createPostForm" onsubmit="handleCreatePost(event)">
            <div class="modal-body space-y-6 bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
                <!-- Title Input -->
                <div class="space-y-3">
                    <label class="label flex items-center gap-2.5 text-gray-900 dark:text-white font-semibold">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        Post Title
                        <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="postTitle" 
                        name="title" 
                        class="input focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-800/50 dark:text-white border-gray-300 dark:border-gray-600 rounded-xl px-4 py-3 text-sm sm:text-base transition-all duration-200" 
                        placeholder="What's your question about?" 
                        required 
                        maxlength="255"
                        autocomplete="off">
                    <p class="help text-xs sm:text-sm flex items-center gap-1.5 text-gray-500 dark:text-gray-400">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Be specific and clear to get better responses
                    </p>
                </div>
                
                <!-- Content Textarea -->
                <div class="space-y-3">
                    <label class="label flex items-center gap-2.5 text-gray-900 dark:text-white font-semibold">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Post Content
                        <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="postContent" 
                        name="content" 
                        class="input focus:ring-2 focus:ring-blue-500 focus:border-blue-500 min-h-[180px] sm:min-h-[220px] resize-none dark:bg-gray-800/50 dark:text-white border-gray-300 dark:border-gray-600 rounded-xl px-4 py-3 text-sm sm:text-base transition-all duration-200" 
                        rows="8" 
                        placeholder="Describe your question in detail. Include any relevant information, code snippets, error messages, or context that might help others understand and respond to your question..."
                        required 
                        maxlength="5000"></textarea>
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <p class="help text-xs sm:text-sm flex items-center gap-1.5 text-gray-500 dark:text-gray-400">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Provide as much detail as possible
                        </p>
                        <span class="text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400" id="charCount">0 / 5000</span>
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-foot bg-white dark:bg-gray-800 flex flex-col sm:flex-row justify-end gap-3 sm:gap-3 border-t border-gray-200 dark:border-gray-700">
                <button 
                    type="button"
                    onclick="closeCreateModal()" 
                    class="px-5 py-2.5 text-sm sm:text-base font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-all duration-200 border border-gray-300 dark:border-gray-600 w-full sm:w-auto order-2 sm:order-1">
                    Cancel
                </button>
                <button 
                    type="submit" 
                    class="group relative px-6 sm:px-8 py-2.5 sm:py-3 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:from-blue-700 hover:via-indigo-700 hover:to-purple-700 text-white text-sm sm:text-base font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 transition-all duration-300 hover:scale-105 active:scale-100 overflow-hidden w-full sm:w-auto order-1 sm:order-2">
                    <span class="relative z-10 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Create Post</span>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Forum Posts Management (Client-side only)
let posts = [];

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadPosts();
    updateStats();
    setupCharCounter();
});

// Character counter for textarea
function setupCharCounter() {
    const contentTextarea = document.getElementById('postContent');
    const charCount = document.getElementById('charCount');
    
    if (contentTextarea && charCount) {
        contentTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = `${length} / 5000`;
            
            if (length > 4500) {
                charCount.classList.add('text-red-500');
                charCount.classList.remove('text-gray-500', 'dark:text-gray-400');
            } else {
                charCount.classList.remove('text-red-500');
                charCount.classList.add('text-gray-500', 'dark:text-gray-400');
            }
        });
    }
}

// Load posts from localStorage
function loadPosts() {
    const storedPosts = localStorage.getItem('forumPosts');
    if (storedPosts) {
        posts = JSON.parse(storedPosts);
    }
    renderPosts();
}

// Save posts to localStorage
function savePosts() {
    localStorage.setItem('forumPosts', JSON.stringify(posts));
    renderPosts();
    updateStats();
}

// Create a new post
function handleCreatePost(event) {
    event.preventDefault();
    
    const title = document.getElementById('postTitle').value.trim();
    const content = document.getElementById('postContent').value.trim();
    
    if (title.length < 5) {
        alert('Title must be at least 5 characters long');
        return;
    }
    
    if (content.length < 10) {
        alert('Content must be at least 10 characters long');
        return;
    }
    
    // Create post object
    const newPost = {
        id: Date.now().toString(),
        title: title,
        content: content,
        author: 'You', // You can customize this
        createdAt: new Date().toISOString(),
        replies: [],
        isPinned: false,
        isSolved: false
    };
    
    // Add to beginning of array
    posts.unshift(newPost);
    savePosts();
    
    // Reset form and close modal
    document.getElementById('createPostForm').reset();
    document.getElementById('charCount').textContent = '0 / 5000';
    closeCreateModal();
    
    // Show success message
    showNotification('Post created successfully!', 'success');
}

// Render all posts
function renderPosts() {
    const container = document.getElementById('postsContainer');
    const emptyState = document.getElementById('emptyState');
    
    if (posts.length === 0) {
        container.innerHTML = '';
        emptyState.classList.remove('hidden');
        return;
    }
    
    emptyState.classList.add('hidden');
    
    // Sort posts: pinned first, then by date
    const sortedPosts = [...posts].sort((a, b) => {
        if (a.isPinned && !b.isPinned) return -1;
        if (!a.isPinned && b.isPinned) return 1;
        return new Date(b.createdAt) - new Date(a.createdAt);
    });
    
    container.innerHTML = sortedPosts.map(post => createPostHTML(post)).join('');
}

// Create HTML for a single post
function createPostHTML(post) {
    const date = new Date(post.createdAt);
    const timeAgo = getTimeAgo(date);
    const authorInitial = post.author.charAt(0).toUpperCase();
    const replyCount = post.replies ? post.replies.length : 0;
    const contentPreview = post.content.substring(0, 250);
    const hasMoreContent = post.content.length > 250;
    
    return `
        <article class="group relative overflow-hidden bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm rounded-2xl border border-gray-200/60 dark:border-gray-700/60 shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 cursor-pointer" onclick="window.location.href='/forum/${post.id}'">
            ${post.isPinned ? '<div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 via-orange-500 to-yellow-500"></div>' : ''}
            ${post.isSolved ? '<div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-500"></div>' : ''}
            
            <!-- Decorative gradient -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-blue-500/5 via-purple-500/5 to-pink-500/5 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            
            <!-- Header: Profile Section -->
            <div class="relative flex items-center justify-between px-4 sm:px-5 py-3 sm:py-4 border-b border-gray-200/60 dark:border-gray-700/60">
                <div class="flex items-center gap-3 sm:gap-4 min-w-0 flex-1">
                    <!-- Profile Picture -->
                    <div class="relative flex-shrink-0">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full blur-md opacity-50 group-hover:opacity-75 transition-opacity"></div>
                        <div class="relative w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-600 flex items-center justify-center border-2 border-white dark:border-gray-800 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <span class="text-sm sm:text-base font-bold text-white">${authorInitial}</span>
                        </div>
                    </div>
                    
                    <!-- Author Info -->
                    <div class="flex flex-col min-w-0 flex-1">
                        <div class="flex items-center gap-2 min-w-0 flex-wrap">
                            <span class="text-sm sm:text-base font-bold text-gray-900 dark:text-white truncate">${post.author}</span>
                            ${post.isPinned ? `
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[10px] sm:text-xs font-bold text-amber-700 dark:text-amber-400 bg-amber-100 dark:bg-amber-900/30 flex-shrink-0">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6z"/>
                                </svg>
                                Pinned
                            </span>
                            ` : ''}
                            ${post.isSolved ? `
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[10px] sm:text-xs font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-100 dark:bg-emerald-900/30 flex-shrink-0">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                Solved
                            </span>
                            ` : ''}
                        </div>
                        <span class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-0.5">${timeAgo}</span>
                    </div>
                </div>
            </div>
            
            <!-- Content Section -->
            <div class="relative px-4 sm:px-5 py-3 sm:py-4">
                <!-- Post Title -->
                <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white mb-2 sm:mb-3 leading-tight break-words group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                    ${post.title}
                </h3>
                
                <!-- Post Content -->
                <div class="mb-3">
                    <p class="text-sm sm:text-base text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-wrap break-words line-clamp-3">
                        ${contentPreview}${hasMoreContent ? '...' : ''}
                    </p>
                </div>
            </div>
            
            <!-- Action Bar -->
            <div class="relative px-4 sm:px-5 py-3 border-t border-gray-200/60 dark:border-gray-700/60 bg-gray-50/50 dark:bg-gray-900/50">
                <div class="flex items-center justify-between gap-3">
                    <!-- Left: Action Buttons -->
                    <div class="flex items-center gap-4 sm:gap-5">
                        <!-- Reply Button -->
                        <button onclick="event.stopPropagation(); window.location.href='/forum/${post.id}'" class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200 group/btn">
                            <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <span class="text-sm font-semibold">${replyCount} ${replyCount === 1 ? 'Reply' : 'Replies'}</span>
                        </button>
                    </div>
                    
                    <!-- Right: View Button -->
                    <button onclick="event.stopPropagation(); window.location.href='/forum/${post.id}'" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white text-sm font-semibold transition-all duration-200 hover:scale-105 active:scale-95 shadow-sm hover:shadow-md">
                        <span>View</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </article>
    `;
}

// Update statistics
function updateStats() {
    const totalPosts = posts.length;
    const solvedPosts = posts.filter(p => p.isSolved).length;
    const pinnedPosts = posts.filter(p => p.isPinned).length;
    
    document.getElementById('totalPosts').textContent = totalPosts;
    document.getElementById('solvedPosts').textContent = solvedPosts;
    document.getElementById('pinnedPosts').textContent = pinnedPosts;
    document.getElementById('postCount').textContent = `${totalPosts} ${totalPosts === 1 ? 'Post' : 'Posts'}`;
}

// Get time ago string
function getTimeAgo(date) {
    const now = new Date();
    const diff = now - date;
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);
    
    if (days > 0) return `${days} ${days === 1 ? 'day' : 'days'} ago`;
    if (hours > 0) return `${hours} ${hours === 1 ? 'hour' : 'hours'} ago`;
    if (minutes > 0) return `${minutes} ${minutes === 1 ? 'minute' : 'minutes'} ago`;
    return 'Just now';
}

// Modal functions
function openCreateModal() {
    const modal = document.getElementById('createModal');
    const modalCard = document.getElementById('modalCard');
    const modalBackdrop = document.getElementById('modalBackdrop');
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Animate backdrop and modal in
    setTimeout(() => {
        if (modalBackdrop) {
            modalBackdrop.classList.remove('opacity-0');
            modalBackdrop.classList.add('opacity-100');
        }
        modalCard.classList.remove('scale-95', 'opacity-0');
        modalCard.classList.add('scale-100', 'opacity-100');
    }, 10);
    
    // Focus on title input
    setTimeout(() => {
        document.getElementById('postTitle')?.focus();
    }, 200);
}

function closeCreateModal() {
    const modal = document.getElementById('createModal');
    const modalCard = document.getElementById('modalCard');
    const modalBackdrop = document.getElementById('modalBackdrop');
    
    // Animate modal out
    if (modalBackdrop) {
        modalBackdrop.classList.remove('opacity-100');
        modalBackdrop.classList.add('opacity-0');
    }
    modalCard.classList.remove('scale-100', 'opacity-100');
    modalCard.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }, 300);
    
    // Reset form
    const form = document.getElementById('createPostForm');
    if (form) {
        form.reset();
        const charCount = document.getElementById('charCount');
        if (charCount) {
            charCount.textContent = '0 / 5000';
        }
    }
}

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCreateModal();
    }
});

// Show notification
function showNotification(message, type = 'success') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-20 right-4 sm:right-6 z-50 px-6 py-4 rounded-xl shadow-2xl transform transition-all duration-300 translate-x-0 ${
        type === 'success' 
            ? 'bg-gradient-to-r from-emerald-500 to-teal-600 text-white' 
            : 'bg-gradient-to-r from-red-500 to-pink-600 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span class="font-semibold">${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 10);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(150%)';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}
</script>

<style>
    /* Modern card design with glassmorphism */
    #postsContainer article {
        animation: fadeInUp 0.5s ease-out forwards;
        opacity: 0;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Stagger animation for multiple posts */
    #postsContainer article:nth-child(1) { animation-delay: 0.1s; }
    #postsContainer article:nth-child(2) { animation-delay: 0.2s; }
    #postsContainer article:nth-child(3) { animation-delay: 0.3s; }
    #postsContainer article:nth-child(4) { animation-delay: 0.4s; }
    #postsContainer article:nth-child(5) { animation-delay: 0.5s; }
    #postsContainer article:nth-child(n+6) { animation-delay: 0.6s; }
    
    /* Line clamp utility */
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Enhanced scrollbar for modal */
    .modal-body::-webkit-scrollbar {
        width: 10px;
    }
    
    .modal-body::-webkit-scrollbar-track {
        background: transparent;
        border-radius: 10px;
    }
    
    .modal-body::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #cbd5e1, #94a3b8);
        border-radius: 10px;
        border: 2px solid transparent;
        background-clip: padding-box;
    }
    
    .modal-body::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #94a3b8, #64748b);
        background-clip: padding-box;
    }
    
    /* Dark mode scrollbar */
    .dark .modal-body::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #475569, #334155);
        background-clip: padding-box;
    }
    
    .dark .modal-body::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #334155, #1e293b);
        background-clip: padding-box;
    }
    
    /* Enhanced modal backdrop */
    .modal-backdrop {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        background: rgba(0, 0, 0, 0.6);
    }
    
    /* Modal card animation improvements */
    #modalCard {
        will-change: transform, opacity;
    }
    
    /* Prevent body scroll when modal is open */
    body.modal-open {
        overflow: hidden;
        padding-right: 0;
    }
    
    /* Smooth transitions */
    * {
        transition-property: color, background-color, border-color, transform, opacity, box-shadow;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Focus visible improvements */
    button:focus-visible,
    input:focus-visible,
    textarea:focus-visible {
        outline: 2px solid #3b82f6;
        outline-offset: 2px;
    }
    
    /* Loading state */
    @keyframes shimmer {
        0% {
            background-position: -1000px 0;
        }
        100% {
            background-position: 1000px 0;
        }
    }
    
    .loading {
        background: linear-gradient(
            90deg,
            #f0f0f0 0%,
            #e0e0e0 50%,
            #f0f0f0 100%
        );
        background-size: 1000px 100%;
        animation: shimmer 2s infinite;
    }
    
    .dark .loading {
        background: linear-gradient(
            90deg,
            #1e293b 0%,
            #334155 50%,
            #1e293b 100%
        );
        background-size: 1000px 100%;
    }
</style>
@endsection
