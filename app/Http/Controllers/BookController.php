<?php

namespace App\Http\Controllers;

use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Resources\Book\BookResource;
use App\Models\Book;
class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $books=Book::all();
return response()->json(BookResource::collection($books));
        //
    }

    /*
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request )
    {
        $book=Book::create($request->validated());
        return response()->json(new BookResource($book));
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book=Book::findOrFail($id);;
        return response()->json(new BookResource($book));
        
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(UpdateBookRequest $request, string $id)
   {
    $book=Book::findOrFail($id);

    $book->update($request->validated());
        return response()->json(new BookResource($book));
        //
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book=Book::findOrFail($id);
        $book->delete;
        return response()->json(['message'=>'book deleted successfully']);
        //
    }
}