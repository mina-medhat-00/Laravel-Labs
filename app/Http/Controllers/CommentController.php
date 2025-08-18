<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, string $post_id)
    {
        $post = Post::findOrFail($post_id);

        $post->comments()->create([
            'body' => $request->body,
            'user_id' => $request->user_id,
            'commentable_id' => $request->commentable_id,
            'commentable_type' => $request->commentable_type,
        ]);

        return redirect()->route('posts.show', $post);
    }
}
