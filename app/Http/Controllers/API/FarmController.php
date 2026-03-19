<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseAPIController;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FarmController extends BaseAPIController
{
    public function index()
    {
        $farms = Farm::with(['farmCategory', 'user', 'iotDevices'])->get();
        return $this->successResponse($farms);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'farm_category_id' => 'required|exists:farm_categories,id',
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|max:50|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $farm = Farm::create($request->all());
        $farm->load(['farmCategory', 'user', 'iotDevices']);
        
        return $this->successResponse($farm, 'Farm created successfully', 201);
    }

    public function show(string $id)
    {
        $farm = Farm::with(['farmCategory', 'user', 'iotDevices', 'userFarms'])->find($id);
        
        if (!$farm) {
            return $this->notFoundResponse('Farm not found');
        }

        return $this->successResponse($farm);
    }

    public function update(Request $request, string $id)
    {
        $farm = Farm::find($id);
        
        if (!$farm) {
            return $this->notFoundResponse('Farm not found');
        }

        $validator = Validator::make($request->all(), [
            'farm_category_id' => 'sometimes|exists:farm_categories,id',
            'user_id' => 'sometimes|exists:users,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|string|max:50|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $farm->update($request->all());
        $farm->load(['farmCategory', 'user', 'iotDevices']);
        
        return $this->successResponse($farm, 'Farm updated successfully');
    }

    public function destroy(string $id)
    {
        $farm = Farm::find($id);
        
        if (!$farm) {
            return $this->notFoundResponse('Farm not found');
        }

        $farm->delete();
        return $this->successResponse(null, 'Farm deleted successfully');
    }
}
