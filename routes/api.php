<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/posts', function () {
    return \App\Models\Posts::all();
});


Route::post('/create-post', [PostController::class, 'createPost']);

Route::delete('/delete-post/{id}', function ($id) {
    $post = \App\Models\Posts::find($id);

    if (!$post) {
        return response()->json(['message' => 'Post not found'], 404);
    }

    $post->delete();

    return response()->json(['message' => 'Post deleted successfully']);
});

Route::put('/update-post/{id}', function (Request $request, $id) {

    $post = \App\Models\Posts::find($id);

    if (!$post) {
        return response()->json(['message' => 'Post not found'], 404);
    }

    $post->title = $request->title;
    $post->author = $request->author;
    $post->category = $request->category;
    $post->status = $request->status;
    $post->content = $request->content;
    $post->save();

    return response()->json(['message' => 'Post updated successfully']);
});