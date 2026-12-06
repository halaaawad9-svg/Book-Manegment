<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class book extends Model
{
     protected $fillable = [
        'name',
     'author_id',
        'discreption',
    ];
public function auther(){
     return $this->belongsTo(Auther::class,'author_id'); 
}
}
