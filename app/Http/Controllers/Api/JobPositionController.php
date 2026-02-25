<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobPosition;

class JobPositionController extends Controller
{
    public function index()
    {
        return response()->json(['data' => JobPosition::orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'nullable|string',
            'title' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $position = JobPosition::create($data);

        return response()->json($position, 201);
    }

    public function show($id)
    {
        $position = JobPosition::findOrFail($id);
        return response()->json($position);
    }

    public function update(Request $request, $id)
    {
        $position = JobPosition::findOrFail($id);
        $data = $request->validate([
            'code' => 'nullable|string',
            'title' => 'required|string',
            'description' => 'nullable|string',
        ]);
        $position->update($data);
        return response()->json($position);
    }

    public function destroy($id)
    {
        $position = JobPosition::findOrFail($id);
        $position->delete();
        return response()->json(null, 204);
    }
}
