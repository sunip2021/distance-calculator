<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(5);
        $result = compact('users');
        return view('user.index')->with($result);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {

        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        if ($request->hasFile('profile_pic')) {
            $image = $request->file('profile_pic');
            $file_name = time() . rand(10, 1000) . '_' . $image->getClientOriginalName();
            $image->storeAs('profile_pictures', $file_name);
        
            $data['profile_pic'] = $file_name;
        }
        User::create($data);
      
        return redirect()->route('user.index')->with('success', 'User created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::find($id);
        $result = compact('user');
        return view('user.show')->with($result);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $user = User::find($id);
        $result = compact('user');
        return view('user.edit')->with($result);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $user = User::find($id);
        $data = $request->validated();
      
        if ($request->hasFile('profile_pic')) {
            $image = $request->file('profile_pic');
            $file_name = time() . rand(10, 1000) . '_' . $image->getClientOriginalName();
            $image->storeAs('profile_pictures', $file_name);
        
            $data['profile_pic'] = $file_name;
        }
        $user->update($data);
      
        return redirect()->route('user.index')->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $query = User::where('id', $id)
            ->delete();
        return redirect()->route("user.index")->with('success', 'Successfully Deleted');;
    }
}
