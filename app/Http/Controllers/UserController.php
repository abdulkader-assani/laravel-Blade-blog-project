<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(User $user)
    {
        $this->authorize("view", $user);

        // if ($request->user()->cannot('view', $user)) {
        //     abort(403);
        // }

        $users = User::all();
        return view("users.index", compact("users"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize("create", User::class);

        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, User $user)
    {
        $this->authorize("create", $user);

        $request->validate([
            "name" => "required|string",
            "email" => "required|email|unique:App\Models\User",
            "password" => "required",
            "image" => "required|image"
        ]);

        if ($file = $request->file('image')) {
            $image_name = $file->getClientOriginalName() . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/images/users'), $image_name);
        }

        User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "image" => $image_name,
        ]);

        return redirect()->route('users.index')->with('status', 'User Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, User $user)
    {
        $this->authorize("viewAny", $user);

        return view("users.show", compact("user"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, User $user)
    {
        $this->authorize("update", $user);
        
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $this->authorize("update", $user);

        $request->validate([
            "name" => "required|string",
            "email" => "required|email",
            "password" => "required",
            "image" => "image"
        ]);

        
        if ($file = $request->file('image')) {
            $image_name = $file->getClientOriginalName() . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/images/users'), $image_name);
        }else{
            $image_name = $user->image;
        }

        $user->update([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "image" => $image_name,
        ]);

        return redirect()->route('users.index')->with('status', 'User Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user)
    {
        $this->authorize("delete", $user);
        
        if (File::exists("images/users/" . $user->image)) {
            File::delete("images/users/" . $user->image);
        }

        $user->delete();
        return redirect('/users')->with('status', 'User Deleted Successfully');
    }
}
