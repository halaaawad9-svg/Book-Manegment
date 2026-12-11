<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\CategoryRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories=Category::all();
        return response()->json(CategoryResource::collection($categories));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
         $category=Category::create($request->validated());
        return response()->json(new CategoryResource($category));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $category=Category::findOrFail($id);
        return response()->json(new CategoryResource($category));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, string $id)
    {
        $category=Category::findOrFail($id);

    $category->update($request->validated());
        return response()->json(new CategoryResource($category));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category=Category::findOrFail($id);
        $category->delete;
        return response()->json(['message'=>'category deleted successfully']);
    }
}
