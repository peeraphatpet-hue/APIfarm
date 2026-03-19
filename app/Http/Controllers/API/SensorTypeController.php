<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SensorType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SensorTypeController extends Controller
{
    public function index()
    {
        $sensorTypes = SensorType::with('sensorData')->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $sensorTypes
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_name' => 'required|string|max:100',
            'unit' => 'required|string|max:50',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $sensorType = SensorType::create($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Sensor Type created successfully',
            'data' => $sensorType
        ], 201);
    }

    public function show(string $id)
    {
        $sensorType = SensorType::with('sensorData')->find($id);
        
        if (!$sensorType) {
            return response()->json([
                'success' => false,
                'message' => 'Sensor Type not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $sensorType
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'type_name' => 'sometimes|string|max:100',
            'unit' => 'sometimes|string|max:50',
            'description' => 'sometimes|nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $sensorType = SensorType::find($id);
        
        if (!$sensorType) {
            return response()->json([
                'success' => false,
                'message' => 'Sensor Type not found'
            ], 404);
        }

        $sensorType->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Sensor Type updated successfully',
            'data' => $sensorType
        ]);
    }

    public function destroy(string $id)
    {
        $sensorType = SensorType::find($id);
        
        if (!$sensorType) {
            return response()->json([
                'success' => false,
                'message' => 'Sensor Type not found'
            ], 404);
        }

        // Check if sensor type is being used
        if ($sensorType->sensorData()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete sensor type that is in use'
            ], 422);
        }

        $sensorType->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Sensor Type deleted successfully',
            'data' => null
        ]);
    }
}
