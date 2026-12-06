<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Sanvalabs\EloquentSlug\HasSlug;

class Post extends Model
{
    use HasSlug;

    protected $fillable = ['title', 'slug'];
}
