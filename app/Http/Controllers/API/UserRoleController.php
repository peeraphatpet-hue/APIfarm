<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserRoleController extends Controller
{
    public function index()
    {
        $userRoles = UserRole::with('users')->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $userRoles
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role_name' => 'required|string|max:100|unique:user_roles,role_name'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $userRole = UserRole::create($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'User Role created successfully',
            'data' => $userRole
        ], 201);
    }

    public function show(string $id)
    {
        $userRole = UserRole::with('users')->find($id);
        
        if (!$userRole) {
            return response()->json([
                'success' => false,
                'message' => 'User Role not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $userRole
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'role_name' => 'sometimes|string|max:100|unique:user_roles,role_name,'.$id
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $userRole = UserRole::find($id);
        
        if (!$userRole) {
            return response()->json([
                'success' => false,
                'message' => 'User Role not found'
            ], 404);
        }

        $userRole->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'User Role updated successfully',
            'data' => $userRole
        ]);
    }

    public function destroy(string $id)
    {
        $userRole = UserRole::find($id);
        
        if (!$userRole) {
            return response()->json([
                'success' => false,
                'message' => 'User Role not found'
            ], 404);
        }

        // Check if role is being used
        if ($userRole->users()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete role that is assigned to users'
            ], 422);
        }

        $userRole->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'User Role deleted successfully',
            'data' => null
        ]);
    }
}
