<?php

namespace App\Http\Controllers;

use App\Http\Requests\adminUpdateRequest;
use App\Http\Resources\adminUpdateResource;
use App\Models\admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class admins extends Controller
{
    public function createToken(admin $admin)
    {
        $token = $admin->createToken('admin | API')->plainTextToken;

        return response()->json([
            'message' => 'Token created successfully',
            'token'   => $token,
        ], 200);
    }

    public function update(adminUpdateRequest $adminUpdateRequest, admin $admin)
    {
        $data = $adminUpdateRequest->validated();
        $data['password'] = Hash::make($data['password']);

        $admin->update($data);

        return response()->json([
            'message' => 'Admin updated successfully',
            'data'    => new adminUpdateResource($admin),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|max:255',
            'email'    => 'required|email|max:255|unique:admins,email',
            'password' => 'required|min:6',
        ]);

        $data['password'] = Hash::make($data['password']);

        $admin = admin::create($data);

        return response()->json([
            'message' => 'Admin created successfully',
            'data'    => $admin,
        ], 201);
    }

    public function show(admin $admin)
    {
        return response()->json([
            'message' => 'Admin has been fetched',
            'data'    => new adminUpdateResource($admin),
        ]);
    }

    public function destroy(admin $admin)
    {
        $admin->delete();

        return response()->json([
            'message' => 'Admin deleted successfully',
            'data'    => new adminUpdateResource($admin),
        ]);
    }
}
