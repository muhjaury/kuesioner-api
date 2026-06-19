<?php

namespace App\Http\Controllers;

use App\Models\Data;
use Illuminate\Http\Request;

class DataController extends Controller
{
    /**
     * READ: Display a listing of the resource.
     * GET /api/data
     */
    public function index()
    {
        $allData = Data::all();
        return response()->json([
            'success' => true,
            'data' => $allData
        ], 200);
    }

    /**
     * CREATE: Store a newly created resource in storage.
     * POST /api/data
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'uuid'      => 'required|string',
            'user_data' => 'nullable|string',
            'gangguan'  => 'nullable|string',
        ]);

        // Note: 'uuid' is auto-generated in the model's booted method
        $data = Data::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Record created successfully',
            'data' => $data
        ], 201);
    }

    /**
     * READ: Display the specified resource by UUID.
     * GET /api/data/{data:uuid}
     */
    public function show(Data $data)
    {
        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }

    /**
     * UPDATE: Update the specified resource by UUID.
     */
    public function update(Request $request)
    {
        // 1. Validate incoming data, requiring the uuid to exist in the 'data' table
        $validated = $request->validate([
            'uuid'      => 'required|string|exists:data,uuid',
            'user_data' => 'nullable|string',
            'gangguan'  => 'nullable|string',
        ]);

        // 2. Fetch the specific record using the body-provided UUID
        $data = Data::where('uuid', $validated['uuid'])->firstOrFail();

        // 3. Prepare update data - only include fields that are not null (excluding uuid)
        $updateData = array_filter($validated, function ($value, $key) {
            return $key !== 'uuid' && $value !== null;
        }, ARRAY_FILTER_USE_BOTH);

        // 4. Update the record details only with provided fields
        if (!empty($updateData)) {
            $data->update($updateData);
        }

        return response()->json([
            'success' => true,
            'message' => 'Record successfully updated using UUID from request body',
            'data' => $data
        ], 200);
    }

    /**
     * DELETE: Remove the specified resource by UUID.
     * DELETE /api/data/{data:uuid}
     */
    public function destroy(Data $data)
    {
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Record deleted successfully'
        ], 200);
    }
}
