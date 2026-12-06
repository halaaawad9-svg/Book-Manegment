<?php

namespace App\Http\Controllers;

use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Models\book;
class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $book=book::all();
return $book;
return response()->json($book);
        //
    }

    /*
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request )
    {
        $book=book::create($request->validated());
        return response()->json($book);
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book=book::where('id',$id)->get();
        return response()->json($book);
        
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(UpdateBookRequest $request, string $id)
   {
    $book=book::where('id',$id)->firstOrFail();

    $book->update($request->validated());
        return response()->json($book);
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book=book::where('id',$id)->firstOrFail();
        $book->delete;
        return response()->json(['message'=>'book deleted successfully']);
        //
    }
    public function auther($id)
{
    $book = book::findOrFail($id);
    return response()->json($book->auther,);
}
}
