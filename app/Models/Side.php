<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Side extends Model
{
    protected $fillable = [
        'side_title',
        'side_content',
        'side_image',
        'side_category_id',
        'side_author',
    ];
}
