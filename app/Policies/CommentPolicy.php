<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class CommentPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Comment $comment): bool
    {
        return $user->id == $comment->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Comment $comment, Request $request): bool
    {
        $post = Post::where("id", $request->post_id)->first();

        switch ($user->id) {
            case $comment->user_id:
                return true;
                break;

            case $post->user_id:
                return true;
                break;

            default:
                return false;
                break;
        }
    }

}
