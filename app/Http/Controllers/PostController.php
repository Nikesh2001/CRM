<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    public function index()
    {
        return Inertia::render('Posts/Index', [
            'posts' => \App\Models\Post::with('user')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Posts/Create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        \App\Models\Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function show($id)
    {
        $post = \App\Models\Post::with('user')->findOrFail($id);
        return Inertia::render('Posts/Show', ['post' => $post]);
    }

    public function edit($id)
    {
        $post = \App\Models\Post::findOrFail($id);
        return Inertia::render('Posts/Edit', ['post' => $post]);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post = \App\Models\Post::findOrFail($id);
        $post->update($request->only('title', 'content'));

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    
    public function destroy($id)
    {
        $post = \App\Models\Post::findOrFail($id);
        $post->delete();    

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');

    }
}
