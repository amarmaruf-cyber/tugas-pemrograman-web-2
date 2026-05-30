<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['title', 'genre'])]
class film extends Model
{
   /** @use HasFactory<\Database\Factories\FilmFactory> */
    use HasFactory;

    protected $fillable = ['title', 'genre'];


}
