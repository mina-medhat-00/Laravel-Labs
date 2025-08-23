<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return response()->json(['status' => 'success', 'data' => $posts]);
    }

    public function store(Request $request)
    {
        $post = Post::create($request->all());
        return response()->json(['status' => 'success', 'data' => $post], 201);
    }

    public function show(string $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['status' => 'fail', 'data' => 'not found'], 404);
        }
        return response()->json(['status' => 'success', 'data' => $post]);
    }

    public function update(Request $request, string $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['status' => 'fail', 'data' => 'not found'], 404);
        }
        $post->update($request->all);
        return response()->json(['status' => 'success', 'data' => $post]);
    }

    public function destroy(string $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['status' => 'fail', 'data' => 'not found'], 404);
        }
        $post->delete();
        return response()->json(['status' => 'success', 'data' => 'post deleted successfully']);
    }
}
