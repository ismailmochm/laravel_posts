<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        try {
            $posts = Post::where('user_id', Auth::id())->latest()->paginate(10);
            return view('posts.index', compact('posts'));
        } catch (\Exception $e) {
            return view('posts.error', [
                'error' => $e->getMessage()
            ]);
        }
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $request = [
            'title'   => $validated['title'],
            'body' => $validated['body'] ?? null,
            'user_id' => session('user_id'), // ambil dari session
        ];

        Post::create($request);

        return redirect()->route('posts.index')->with('success', 'Post created.');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $request = [
            'title'   => $validated['title'],
            'body' => $validated['body'] ?? null,
            'user_id' => session('user_id'), // ambil dari session
        ];

        $post->update($request);

        return redirect()->route('posts.index')->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted.');
    }
}
