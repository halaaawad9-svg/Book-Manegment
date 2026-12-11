<?php

namespace App\Http\Controllers;

use App\Http\Requests\Author\UpdateAuthorRequest;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Resources\Author\AuthorResource;
use App\Http\Resources\Book\BookResource;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;

class AuthorbookController extends Controller
{
    public function index($id){
        $author =Author::findOrFail($id);
        $books=$author->books()->get();
        return response()->json(BookResource::collection($books));
    }
    public function store(StoreBookRequest $request ,$id){
        $data=$request->validated();
  $author =Author::findOrFail($id);
$book=$author->books()->create($data);
return response()->json(new BookResource($book));

    }
     public function show( $id){
       $book=Book::findOrFail($id);
  $author =$book->author;

return response()->json(new AuthorResource($author));

    }

    public function update(UpdateBookRequest $request, string $id)
   {
    $data=$request->validated();
    $book=Book::findOrFail($id);
   $book->update($data);
    return response()->json(new BookResource($book->load('author')));

        //
    }
     public function destroy(string $id)
    {
        $book =Book::findOrFail($id);
        $book->author()->dissociate();
       return response()->json(['message' => 'Author deleted from book successfully']);
    }
  
}
