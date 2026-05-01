<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
 protected $fillable = [
    'title', 
    'synopsis', 
    'year', 
    'cover' // <-- ¡Este campo DEBE estar aquí!
];
}
