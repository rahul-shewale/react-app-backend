<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    function createPost(Request $request)
    {
        // Validate incoming request
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|in:Published,Draft',
            'content' => 'required|string',
        ]);

        // If validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Create Post
        $post = new \App\Models\Posts();
        $post->title = $request->title;
        $post->author = $request->author;
        $post->category = $request->category;
        $post->status = $request->status;
        $post->content = $request->content;
        $post->save();

        return response()->json([
            'status' => true,
            'message' => 'Post created successfully'
        ], 201);
    }
}