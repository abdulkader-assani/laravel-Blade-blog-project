<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TagController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize("view", Tag::class);

        $tags = Tag::all();
        return view("tags.index", compact("tags"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize("create", Tag::class);

        return view("tags.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize("create", Tag::class);

        $request->validate([
            "tag_name"=>"required|string"
        ]);

        Tag::create([
            'tag_name' => $request->tag_name,
        ]);

        return redirect()->route("tags.index")->with('status', 'Tag Created Successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tag $tag)
    {
        $this->authorize("update", $tag);

        return view("tags.edit", compact("tag"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tag $tag)
    {
        $this->authorize("update", $tag);

        $request->validate([
            "tag_name"=>"required|string"
        ]);
        
        $tag->update([
            'tag_name' => $request->tag_name
        ]);

        return redirect()->route("tags.index")->with('status', 'Tag Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        $this->authorize("delete", $tag);

        $tag->delete();
        return redirect()->route("tags.index")->with('status', 'Tag Deleted Successfully');
    }
}
