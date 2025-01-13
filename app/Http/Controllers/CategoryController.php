<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize("view", Category::class);

        $categories = Category::all();
        return view("categories.index", compact("categories"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize("create", Category::class);

        return view("categories.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Category $category)
    {
        $this->authorize("create", $category);

        $request->validate([
            'title' => 'required|string',
            'image' => 'required|image',
        ]);

        if ($file = $request->file('image')) {
            $image_name = $file->getClientOriginalName() . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/images/categories'), $image_name);
        }

        Category::create([
            'title' => $request->title,
            "image" => $image_name
        ]);

        return redirect()->route("categories.index")->with('status', 'Category Created Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $this->authorize("update", $category);

        return view("categories.edit", compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $this->authorize("update", $category);

        $request->validate([
            'title' => 'required|string',
            'image' => 'image',
        ]);

        if ($file = $request->file('image')) {
            $image_name = $file->getClientOriginalName() . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/images/categories'), $image_name);
        } else {
            $image_name = $category->image;
        }

        $category->update([
            'title' => $request->title,
            'image' => $image_name,
        ]);

        return redirect()->route("categories.index")->with('status', 'Category Updates Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->authorize("delete", $category);

        if (File::exists("images/categories/" . $category->image)) {
            File::delete("images/categories/" . $category->image);
        }
        $category->delete();
        return redirect()->route("categories.index")->with('status', 'Category Deleted Successfully');
    }
}
