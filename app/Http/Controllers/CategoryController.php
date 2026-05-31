<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
// use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function Store(CategoryRequest $request)
    {
        $validatedData = $request->validated();
        $category = \App\Models\Category::create($validatedData);
        return response()->json(['message' => 'Category created successfully', 'category' => $category], 201);
    }

public function Index()
    {
        $categories = \App\Models\Category::all();
        return response()->json(['categories' => $categories], 200);
    }

    public function Show($id)
    {
        $category = \App\Models\Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        return response()->json(['category' => $category], 200);
    }

    public function Update(CategoryRequest $request, $id)
    {
        $category = \App\Models\Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        $validatedData = $request->validated();
        $category->update($validatedData);
        return response()->json(['message' => 'Category updated successfully', 'category' => $category], 200);
    }

    public function Destroy($id)
    {
        $category = \App\Models\Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        $category->delete();
        return response()->json(['message' => 'Category deleted successfully'], 200);
    }


}
