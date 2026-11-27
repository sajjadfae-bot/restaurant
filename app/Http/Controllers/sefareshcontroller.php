<?php

namespace App\Http\Controllers;

use App\Http\Resources\sefareshresource;
use App\Models\sefaresh;
use Illuminate\Http\Request;

class sefareshcontroller extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'  => 'required|max:255',
            'name'   => 'required|max:255',
            'status' => 'sometimes|max:255',
        ]);

        $sefaresh = sefaresh::create($data);
        $sefaresh->refresh();

        return response()->json([
            'message' => 'Order created successfully',
            'data'    => new sefareshresource($sefaresh),
        ], 201);
    }

    public function show(sefaresh $sefaresh)
    {
        return response()->json([
            'message' => 'Order has been fetched',
            'data'    => new sefareshresource($sefaresh),
        ]);
    }

    public function update(Request $request, sefaresh $sefaresh)
    {
        $data = $request->validate([
            'title'  => 'sometimes|required|max:255',
            'name'   => 'sometimes|required|max:255',
            'status' => 'sometimes|required|max:255',
        ]);

        $sefaresh->update($data);

        return response()->json([
            'message' => 'Order updated successfully',
            'data'    => new sefareshresource($sefaresh),
        ]);
    }

    public function destroy(sefaresh $sefaresh)
    {
        $sefaresh->delete();

        return response()->json([
            'message' => 'Order deleted successfully',
            'data'    => new sefareshresource($sefaresh),
        ]);
    }
}
