<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ActuatorCommand;
use App\Models\IotDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ActuatorCommandController extends Controller
{
    public function index()
    {
        $actuatorCommands = ActuatorCommand::with(['iotDevice', 'autoRule'])->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $actuatorCommands
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'iot_device_id' => 'required|exists:iot_devices,id',
            'auto_rule_id' => 'nullable|exists:auto_rules,id',
            'actuator_prefix' => 'required|string',
            'pin' => 'nullable|string',
            'val' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $actuatorCommand = ActuatorCommand::create($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Actuator Command created successfully',
            'data' => $actuatorCommand->load(['iotDevice', 'autoRule'])
        ], 201);
    }

    public function show(string $id)
    {
        $actuatorCommand = ActuatorCommand::with(['iotDevice', 'autoRule'])->find($id);
        
        if (!$actuatorCommand) {
            return response()->json([
                'success' => false,
                'message' => 'Actuator Command not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $actuatorCommand
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'iot_device_id' => 'sometimes|exists:iot_devices,id',
            'auto_rule_id' => 'sometimes|nullable|exists:auto_rules,id',
            'actuator_prefix' => 'sometimes|string',
            'pin' => 'sometimes|nullable|string',
            'val' => 'sometimes|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $actuatorCommand = ActuatorCommand::find($id);
        
        if (!$actuatorCommand) {
            return response()->json([
                'success' => false,
                'message' => 'Actuator Command not found'
            ], 404);
        }

        $actuatorCommand->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Actuator Command updated successfully',
            'data' => $actuatorCommand->load(['iotDevice', 'autoRule'])
        ]);
    }

    public function destroy(string $id)
    {
        $actuatorCommand = ActuatorCommand::find($id);
        
        if (!$actuatorCommand) {
            return response()->json([
                'success' => false,
                'message' => 'Actuator Command not found'
            ], 404);
        }

        $actuatorCommand->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Actuator Command deleted successfully',
            'data' => null
        ]);
    }
}
