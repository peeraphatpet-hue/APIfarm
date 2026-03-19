<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseAPIController;
use App\Models\FarmCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FarmCategoryController extends BaseAPIController
{
    public function index()
    {
        $categories = FarmCategory::with('farms')->get();
        return $this->successResponse($categories);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $category = FarmCategory::create($request->all());
        $category->load('farms');
        
        return $this->successResponse($category, 'Farm Category created successfully', 201);
    }

    public function show(string $id)
    {
        $category = FarmCategory::with('farms')->find($id);
        
        if (!$category) {
            return $this->notFoundResponse('Farm Category not found');
        }

        return $this->successResponse($category);
    }

    public function update(Request $request, string $id)
    {
        $category = FarmCategory::find($id);
        
        if (!$category) {
            return $this->notFoundResponse('Farm Category not found');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $category->update($request->all());
        $category->load('farms');
        
        return $this->successResponse($category, 'Farm Category updated successfully');
    }

    public function destroy(string $id)
    {
        $category = FarmCategory::find($id);
        
        if (!$category) {
            return $this->notFoundResponse('Farm Category not found');
        }

        $category->delete();
        return $this->successResponse(null, 'Farm Category deleted successfully');
    }
}
