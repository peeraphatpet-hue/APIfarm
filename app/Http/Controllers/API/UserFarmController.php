<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\UserFarm;
use App\Models\User;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserFarmController extends Controller
{
    public function index()
    {
        $userFarms = UserFarm::with(['user', 'farm'])->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $userFarms
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'farm_id' => 'required|exists:farms,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check for duplicate
        $existing = UserFarm::where('user_id', $request->user_id)
                            ->where('farm_id', $request->farm_id)
                            ->first();
        
        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'User-Farm relationship already exists'
            ], 422);
        }

        $userFarm = UserFarm::create($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'User-Farm relationship created successfully',
            'data' => $userFarm->load(['user', 'farm'])
        ], 201);
    }

    public function show(string $id)
    {
        $userFarm = UserFarm::with(['user', 'farm'])->find($id);
        
        if (!$userFarm) {
            return response()->json([
                'success' => false,
                'message' => 'User-Farm relationship not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $userFarm
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'sometimes|exists:users,id',
            'farm_id' => 'sometimes|exists:farms,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $userFarm = UserFarm::find($id);
        
        if (!$userFarm) {
            return response()->json([
                'success' => false,
                'message' => 'User-Farm relationship not found'
            ], 404);
        }

        $userFarm->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'User-Farm relationship updated successfully',
            'data' => $userFarm->load(['user', 'farm'])
        ]);
    }

    public function destroy(string $id)
    {
        $userFarm = UserFarm::find($id);
        
        if (!$userFarm) {
            return response()->json([
                'success' => false,
                'message' => 'User-Farm relationship not found'
            ], 404);
        }

        $userFarm->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'User-Farm relationship deleted successfully',
            'data' => null
        ]);
    }
}
