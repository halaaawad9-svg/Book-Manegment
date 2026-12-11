<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookCategory\BookCategoryRequest;
use App\Http\Resources\Book\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class BookCategoryController extends Controller
{
    public function attach(BookCategoryRequest $request,$id){
        $data=$request->validated();
        $book=Book::findOrFail($id);
        $book->categories()->attach($data['category_ids']);
        return response()->json(new BookResource($book->load('categories')));
    }
     public function detach(BookCategoryRequest $request,$id){
        $data=$request->validated();
        $book=Book::findOrFail($id);
        $book->categories()->detach($data['category_ids']);
        return response()->json(new BookResource($book->load('categories')));
    }
     public function sync(BookCategoryRequest $request,$id){
        $data=$request->validated();
        $book=Book::findOrFail($id);
        $book->categories()->sync($data['category_ids']);
        return response()->json(new BookResource($book->load('categories')));
    }
      public function syncWithoutDetaching(BookCategoryRequest $request,$id){
        $data=$request->validated();
        $book=Book::findOrFail($id);
        $book->categories()->syncWithoutDetaching($data['category_ids']);
        return response()->json(new BookResource($book->load('categories')));
    }
     public function toggle(BookCategoryRequest $request,$id){
        $data=$request->validated();
        $book=Book::findOrFail($id);
        $book->categories()->toggle($data['category_ids']);
        return response()->json(new BookResource($book->load('categories')));
    }

}
