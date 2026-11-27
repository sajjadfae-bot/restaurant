<?php

namespace App\Http\Controllers;

use App\Http\Resources\usersresource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class usercontroller extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|max:255',
            'lastname' => 'required|max:255',
            'number'   => 'required|max:255|unique:users,number',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'sometimes|min:6',
        ]);

        $data['password'] = Hash::make($data['password'] ?? Str::random(12));

        $User = User::create($data);

        return response()->json([
            'message' => 'User created successfully',
            'data'    => new usersresource($User),
        ], 201);
    }

    public function show(User $user)
    {
        return response()->json([
            'message' => 'User has been fetched',
            'data'    => new usersresource($user),
        ]);
    }

    public function update(Request $request, User $user)
    {
        if ($request->filled('password')) {
            $request->merge(['password' => Hash::make($request->password)]);
        }

        $user->update($request->all());

        return response()->json([
            'message' => 'User updated successfully',
            'data'    => new usersresource($user),
        ]);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
            'data'    => new usersresource($user),
        ]);
    }
}
