<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Sanvalabs\EloquentImage\HasImage;

class Photo extends Model
{
    use HasImage;

    /**
     * Only "title" is needed for the package. The original_* and stored_*
     * columns are for the demo's before and after table.
     */
    protected $fillable = [
        'title',
        'original_size', 'original_type', 'original_width', 'original_height',
        'stored_size', 'stored_type', 'stored_width', 'stored_height',
    ];
}
