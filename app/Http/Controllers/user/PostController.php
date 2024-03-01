<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('user.posts.index', compact('posts'));
    }
    public function show(Post $post)
    {
        return view('user.posts.show', compact('post'));
    }
    }
