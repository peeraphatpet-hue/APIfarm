<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SensorData;
use App\Models\IotDevice;
use App\Models\SensorType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SensorDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sensorData = SensorData::with(['iotDevice', 'sensorType'])->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $sensorData
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'iot_device_id' => 'required|exists:iot_devices,id',
            'sensor_prefix' => 'nullable|string|max:50',
            'val' => 'required|numeric',
            'sensor_type_id' => 'required|exists:sensor_types,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $sensorData = SensorData::create([
            'iot_device_id' => $request->iot_device_id,
            'sensor_prefix' => $request->sensor_prefix,
            'val' => $request->val,
            'sensor_type_id' => $request->sensor_type_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sensor Data created successfully',
            'data' => $sensorData->load(['iotDevice', 'sensorType'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sensorData = SensorData::with(['iotDevice', 'sensorType'])->find($id);
        
        if (!$sensorData) {
            return response()->json([
                'success' => false,
                'message' => 'Sensor Data not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $sensorData
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'iot_device_id' => 'sometimes|exists:iot_devices,id',
            'sensor_prefix' => 'sometimes|nullable|string|max:50',
            'val' => 'sometimes|numeric',
            'sensor_type_id' => 'sometimes|exists:sensor_types,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $sensorData = SensorData::find($id);
        
        if (!$sensorData) {
            return response()->json([
                'success' => false,
                'message' => 'Sensor Data not found'
            ], 404);
        }

        $sensorData->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Sensor Data updated successfully',
            'data' => $sensorData->load(['iotDevice', 'sensorType'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sensorData = SensorData::find($id);
        
        if (!$sensorData) {
            return response()->json([
                'success' => false,
                'message' => 'Sensor Data not found'
            ], 404);
        }

        $sensorData->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Sensor Data deleted successfully',
            'data' => null
        ]);
    }
}
