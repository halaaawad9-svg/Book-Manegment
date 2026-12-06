<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Auther extends Model
{
     protected $fillable = [
     'name',
     'phone_number',
     'age',
     'email',
   ];
   public function books(){
   return $this->hasMany(book::class,'author_id');
}
}

