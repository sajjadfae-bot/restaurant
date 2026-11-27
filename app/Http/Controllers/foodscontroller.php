<?php

namespace App\Http\Controllers;

use App\Http\Resources\foodsresource;
use App\Models\foods;
use Illuminate\Http\Request;

class foodscontroller extends Controller
{
    public function store(Request $request)
    {
        $foods = foods::create($request->all());

        return response()->json([
            'message' => 'Food created successfully',
            'data'    => new foodsresource($foods),
        ], 201);
    }

    public function show(foods $foods)
    {
        return response()->json([
            'message' => 'Food has been fetched',
            'data'    => new foodsresource($foods),
        ]);
    }

    public function update(Request $request, foods $foods)
    {
        $foods->update($request->all());

        return response()->json([
            'message' => 'Food updated successfully',
            'data'    => new foodsresource($foods),
        ]);
    }

    public function destroy(foods $foods)
    {
        $foods->delete();

        return response()->json([
            'message' => 'Food deleted successfully',
            'data'    => new foodsresource($foods),
        ]);
    }
}
