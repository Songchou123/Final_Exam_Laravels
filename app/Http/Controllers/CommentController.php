<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => ['required','string', 'max:2000'],
        ]);

        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'content' => $validated['content'],
        ]);

        $comment->load('user');

        return back()->with('success', 'Comment added successfully!');
    }

    public function destroy(Comment $comment)
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $comment->delete();

            return back()->with('success', 'Comment deleted successfully.');
        }

        if (
            $user->role === 'author' &&
            $comment->post->user_id === $user->id
        ) {
            $comment->delete();

            return back()->with('success', 'Comment deleted successfully.');
        }

        abort(403, 'You are not allowed to delete this comment.');
    }
}