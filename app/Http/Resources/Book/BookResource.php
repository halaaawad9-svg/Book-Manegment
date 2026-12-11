<?php

namespace App\Http\Resources\Book;

use App\Http\Resources\Author\AuthorResource;
use App\Http\Resources\Category\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'id'=>$this->id,
            'author_id'=>$this->author_id,
            'name'=>$this->name,
            'discreption'=>$this->discreption,
     'author'=>new AuthorResource($this->whenLoaded('author')),
     'categories'=> CategoryResource::collection($this->whenLoaded('categories'))
        ];
    }
}
