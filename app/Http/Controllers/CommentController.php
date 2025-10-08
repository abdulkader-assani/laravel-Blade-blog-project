<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "content" => "required|string",
        ]);

        Comment::create([
            'user_id' => Auth::user()->id,
            'post_id' => $request->post_id,
            'content' => $request->content
        ]);

        return redirect()->route('posts.show', $request->post_id)->with('status_del', 'Comment Created Successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        $this->authorize("update", $comment);

        $request->validate([
            "content" => "required|string",
        ]);
        
        $comment->update([
            'user_id' => Auth::user()->id,
            'post_id' => $request->post_id,
            'content' => $request->content
        ]);

        return redirect()->route('posts.show', $request->post_id)->with('status_del', 'Comment Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Comment $comment)
    {   
        $this->authorize("delete", [$comment, $request]);

        $comment->delete();
        return redirect()->route('posts.show', $request->post_id)->with('status_del', 'Comment Deleted Successfully');
    }
}
