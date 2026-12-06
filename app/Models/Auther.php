<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auther extends Model
{
     protected $fillable = [
        'name',
     'phone_number',
     'age',
     'email',
        'discreption',];
}
