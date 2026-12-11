<?php

namespace App\Http\Controllers;

use App\Http\Requests\Author\StoreAuthorRequest;
use App\Http\Requests\Author\UpdateAuthorRequest;
use App\Http\Resources\Author\AuthorResource;
use App\Models\Author;
use Illuminate\Http\Request;


class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors=Author::all();
        return response()->json(AuthorResource::collection($authors));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAuthorRequest $request)
    {
          $author=Author::create($request->validated());
              return response()->json( new AuthorResource($author));
    }
        
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $author = Author::findOrFail($id);
        return response()->json(new AuthorResource($author));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAuthorRequest $request, string $id)
    {
        $author = Author::findOrFail($id);
        $author->update($request->validated());
        return response()->json(new AuthorResource($author));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $author =Author::findOrFail($id);
        $author->delete();
       return response()->json(['message' => 'Auther deleted successfully']);
    }
  
}
