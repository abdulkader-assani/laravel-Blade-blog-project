<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Image;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class PostController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return view("posts.index", compact("posts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $posts = Post::all();
        $tags = Tag::all();
        $categories = Category::all();

        return view('posts.create', compact('posts', 'tags', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'cover' => 'image',
        ]);

        if ($file = $request->file('cover')) {
            $cover_name = $file->getClientOriginalName() . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/images/posts/cover'), $cover_name);
        }
        $post = new Post([
            'user_id' => Auth::user()->id,
            'category_id' => $request->category,
            'title' => $request->title,
            'content' => $request->content,
            "cover" => $cover_name
        ]);
        $post->save();

        $post->tags()->sync($request->tags);

        if ($files = $request->file('images')) {
            foreach ($files as $file) {
                $image_name = $file->getClientOriginalName() . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('/images/posts/images'), $image_name);
                Image::create([
                    'image' => $image_name,
                    'post_id' => $post->id
                ]);
            }
        }

        return redirect()->route('posts.index')->with('status', 'Post Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $tags = Tag::all();
        $comment = Comment::all();
        return view("posts.show", compact("post", 'tags', "comment"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $this->authorize("update", $post);

        $tags = Tag::all();
        $categories = Category::all();

        return view('posts.edit', compact('post', 'tags', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $this->authorize("update", $post);

        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'cover' => 'image',
        ]);

        if ($file = $request->file('cover')) {
            $cover_name = $file->getClientOriginalName() . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/images/posts/cover'), $cover_name);
        } else {
            $cover_name = $post->cover;
        }

        if ($files = $request->file('images')) {
            foreach ($files as $file) {
                $image_name = $file->getClientOriginalName() . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('/images/posts/images'), $image_name);
                Image::create([
                    'image' => $image_name,
                    'post_id' => $post->id
                ]);
            }
        }

        $post->update([
            'user_id' => Auth::user()->id,
            'category_id' => $request->category,
            'title' => $request->title,
            'content' => $request->content,
            "cover" => $cover_name
        ]);

        $post->tags()->sync($request->tags);

        return redirect()->route('posts.show', $post->id)->with('status', 'Post Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Post $post)
    {
        $this->authorize("delete", $post);

        $post->findOrFail($post->id);
        if (File::exists("images/posts/cover/" . $post->cover)) {
            File::delete("images/posts/cover/" . $post->cover);
        }
        $images = Image::where("post_id", $post->id)->get();
        foreach ($images as $image) {
            if (File::exists("images/posts/images/" . $image->image)) {
                File::delete("images/posts/images/" . $image->image);
            }
        }
        $post->delete();
        return redirect('/posts')->with('status', 'Post Deleted Successfully');
    }

    public function deleteimage($id)
    {
        $images = Image::findOrFail($id);
        if (File::exists("images/posts/images/" . $images->image)) {
            File::delete("images/posts/images/" . $images->image);
        }

        Image::find($id)->delete();
        return back();
    }
}
