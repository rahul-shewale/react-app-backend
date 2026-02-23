<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    function createPost(Request $request) {
        $post = new \App\Models\Posts();
        $post->title = $request->input('title');
        $post->author = $request->input('author');
        $post->category = $request->input('category');
        $post->status = $request->input('status');
        $post->content = $request->input('content');
        $post->save();

        return response()->json(['message' => 'Post created successfully']);
    }
}
