<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index',['posts'=>$posts]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        Post::create($request->only(['title','content','published_at']));
        return redirect('/posts');
    }

    public function edit($id)
    {
        $posts = Post::findOrFail($id);
        return view('posts.edit',['post'=>$posts]);
    }

    public function update(Request $request,$id)
    {
        Post::findOrFail($id)->update($request->only(['title', 'content', 'published_at']));
        return redirect('/posts');
    }

    public function delete($id)
    {
        Post::findOrFail($id)->delete();
        return redirect('/posts');
    }
}