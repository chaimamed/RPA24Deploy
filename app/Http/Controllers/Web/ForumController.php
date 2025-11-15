<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ForumPost;
use App\Models\ForumReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ForumController extends Controller
{
    public function index()
    {
        $posts = ForumPost::with(['user', 'replies'])
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('forum.index', compact('posts'));
    }

    public function show(ForumPost $post)
    {
        $post->load(['user', 'replies.user']);
        return view('forum.show', compact('post'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'min:5'],
            'content' => ['required', 'string', 'max:5000', 'min:10'],
        ]);

        // Rate limiting check (optional but recommended)
        $recentPosts = ForumPost::where('user_id', auth()->id())
            ->where('created_at', '>', now()->subMinutes(5))
            ->count();

        if ($recentPosts >= 3) {
            return back()->withErrors(['error' => 'Please wait a few minutes before posting again.']);
        }

        // Sanitize input (remove excessive whitespace)
        $validated['title'] = trim($validated['title']);
        $validated['content'] = trim($validated['content']);

        $post = ForumPost::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return redirect()->route('forum.show', $post)->with('status', 'Post created successfully!');
    }

    public function reply(Request $request, ForumPost $post)
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:5000', 'min:5'],
        ]);

        // Rate limiting
        $recentReplies = ForumReply::where('user_id', auth()->id())
            ->where('created_at', '>', now()->subMinutes(2))
            ->count();

        if ($recentReplies >= 5) {
            return back()->withErrors(['error' => 'Please wait a moment before posting another reply.']);
        }

        $isAdmin = in_array(auth()->user()->role, ['admin', 'superadmin']);

        ForumReply::create([
            'forum_post_id' => $post->id,
            'user_id' => auth()->id(),
            'content' => trim($validated['content']),
            'is_admin_response' => $isAdmin,
        ]);

        return redirect()->route('forum.show', $post)->with('status', 'Reply posted successfully!');
    }

    public function togglePin(ForumPost $post)
    {
        // Authorization check
        abort_unless(in_array(auth()->user()->role, ['admin', 'superadmin']), 403);

        $post->update(['is_pinned' => !$post->is_pinned]);

        return back()->with('status', $post->is_pinned ? 'Post pinned!' : 'Post unpinned!');
    }

    public function toggleSolved(ForumPost $post)
    {
        // Authorization check
        abort_unless(in_array(auth()->user()->role, ['admin', 'superadmin']), 403);

        $post->update(['is_solved' => !$post->is_solved]);

        return back()->with('status', $post->is_solved ? 'Marked as solved!' : 'Marked as unsolved!');
    }

    public function destroy(ForumPost $post)
    {
        // Authorization: owner or admin
        abort_unless(
            $post->user_id === auth()->id() || 
            in_array(auth()->user()->role, ['admin', 'superadmin']), 
            403
        );

        $post->delete();

        return redirect()->route('forum.index')->with('status', 'Post deleted successfully!');
    }

    public function destroyReply(ForumReply $reply)
    {
        // Authorization: owner or admin
        abort_unless(
            $reply->user_id === auth()->id() || 
            in_array(auth()->user()->role, ['admin', 'superadmin']), 
            403
        );

        $postId = $reply->forum_post_id;
        $reply->delete();

        return redirect()->route('forum.show', $postId)->with('status', 'Reply deleted successfully!');
    }
}