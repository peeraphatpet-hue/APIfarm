<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AutoRule;
use App\Models\IotDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AutoRuleController extends Controller
{
    public function index()
    {
        $autoRules = AutoRule::with('iotDevice')->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $autoRules
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'iot_device_id' => 'required|exists:iot_devices,id',
            'description' => 'required|string',
            'activate_interval' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $autoRule = AutoRule::create($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Auto Rule created successfully',
            'data' => $autoRule->load('iotDevice')
        ], 201);
    }

    public function show(string $id)
    {
        $autoRule = AutoRule::with('iotDevice')->find($id);
        
        if (!$autoRule) {
            return response()->json([
                'success' => false,
                'message' => 'Auto Rule not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $autoRule
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'iot_device_id' => 'sometimes|exists:iot_devices,id',
            'description' => 'sometimes|string',
            'activate_interval' => 'sometimes|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $autoRule = AutoRule::find($id);
        
        if (!$autoRule) {
            return response()->json([
                'success' => false,
                'message' => 'Auto Rule not found'
            ], 404);
        }

        $autoRule->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Auto Rule updated successfully',
            'data' => $autoRule->load('iotDevice')
        ]);
    }

    public function destroy(string $id)
    {
        $autoRule = AutoRule::find($id);
        
        if (!$autoRule) {
            return response()->json([
                'success' => false,
                'message' => 'Auto Rule not found'
            ], 404);
        }

        $autoRule->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Auto Rule deleted successfully',
            'data' => null
        ]);
    }
}
