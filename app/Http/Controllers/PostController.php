<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // 👈 Make sure this is imported

class PostController extends Controller
{
    public function index()
    {
    // OLD WAY (causes the error)
    // $posts = Auth::user()->posts()->latest()->get();

    // NEW WAY (fixes the error)
    $posts = Auth::user()->posts()->latest()->paginate(10); // Change 10 to how many posts you want per page

    return view('posts.index', compact('posts'));
    }
    public function create()
    {
    return view('posts.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        // Automatically add the current user's ID to the new post
        Auth::user()->posts()->create($validated);

        return redirect()->route('posts.index');
    }

    public function edit(Post $post)
    {
        // Check if the logged-in user owns this post
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        // Check if the logged-in user owns this post
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        $post->update($validated);
        return redirect()->route('posts.index');
    }

    public function destroy(Post $post)
    {
        // Check if the logged-in user owns this post
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $post->delete();
        return redirect()->route('posts.index');
    }

    // Your create() and show() methods should be fine without changes.
}