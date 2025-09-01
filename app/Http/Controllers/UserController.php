<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users= User::orderBy("id", "desc")->get();
        return view('users.index', compact('users'));
    }
     public function create()
    {
        return view('users.create');
    }
    public function store(Request $request)
    {
        $request->validate(
            [
                "name" => ["required", "string", "max:32"],
                "password" => ["required", "string", "min:8", "max:32"],
                "birthday" => ["required", "date", "after:1900-01-01"],
                "avater_path" => ["nullable", "url"],
                "email" => ["required", "unique:users,email", "email"],
            ]
        );
        $user = User::create([
            "name" => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'birthday' => $request->birthday,
            'avater_path' => $request->avater_path
        ]);
        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            "name" => $request->name,
            'email' => $request->email,
            'birthday' => $request->birthday,
            'avater_path' => $request->avater_path
        ]);
        return redirect()->route('users.show',$user->id)->with('success', 'User created successfully!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }
}
