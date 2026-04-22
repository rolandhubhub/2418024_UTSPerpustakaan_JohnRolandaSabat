<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class books extends Model
{
    protected $guarded = [];
    protected $table = 'books'; 
    protected $fillable = ['title', 'author', 'year', 'stock'];
}
