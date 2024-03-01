<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('admin.posts.index', compact('posts'));
    }
    public function create()
    {
        return view('admin.posts.create');
    }
    public function store(PostRequest $request)
    {
        $post = Post::create($request->validated());
        return redirect()->route('admin.posts.index');
    }
    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }
    public function update(PostRequest $request, Post $post)
    {
        $post->update($request->validated());
        return redirect()->route('admin.posts.index');
    }
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index');
    }
}
