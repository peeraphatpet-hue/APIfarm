<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseAPIController;
use App\Models\IotDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class IotDeviceController extends BaseAPIController
{
    public function index()
    {
        $devices = IotDevice::with(['farm', 'sensorData.sensorType', 'actuatorCommands', 'autoRules'])->get();
        return $this->successResponse($devices);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uuid' => 'nullable|string|max:50|unique:iot_devices',
            'farm_id' => 'required|exists:farms,id',
            'description' => 'nullable|string',
            'status' => 'required|string|max:50|in:active,inactive',
            'measurement_unit' => 'nullable|string|max:50',
            'type' => 'required|string|max:255|in:Sensor,Actuator',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $device = IotDevice::create($request->all());
        $device->load(['farm', 'sensorData.sensorType', 'actuatorCommands', 'autoRules']);
        
        return $this->successResponse($device, 'IoT Device created successfully', 201);
    }

    public function show(string $id)
    {
        $device = IotDevice::with(['farm', 'sensorData.sensorType', 'actuatorCommands', 'autoRules'])->find($id);
        
        if (!$device) {
            return $this->notFoundResponse('IoT Device not found');
        }

        return $this->successResponse($device);
    }

    public function update(Request $request, string $id)
    {
        $device = IotDevice::find($id);
        
        if (!$device) {
            return $this->notFoundResponse('IoT Device not found');
        }

        $validator = Validator::make($request->all(), [
            'uuid' => 'nullable|string|max:50|unique:iot_devices,uuid,'.$id,
            'farm_id' => 'sometimes|exists:farms,id',
            'description' => 'nullable|string',
            'status' => 'sometimes|string|max:50|in:active,inactive',
            'measurement_unit' => 'nullable|string|max:50',
            'type' => 'sometimes|string|max:255|in:Sensor,Actuator',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $device->update($request->all());
        $device->load(['farm', 'sensorData.sensorType', 'actuatorCommands', 'autoRules']);
        
        return $this->successResponse($device, 'IoT Device updated successfully');
    }

    public function destroy(string $id)
    {
        $device = IotDevice::find($id);
        
        if (!$device) {
            return $this->notFoundResponse('IoT Device not found');
        }

        $device->delete();
        return $this->successResponse(null, 'IoT Device deleted successfully');
    }
}
