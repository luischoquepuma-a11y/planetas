<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = [
        'nasa_id', 'title', 'description', 'image_url',
        'thumbnail_url', 'media_type', 'center', 'date_created', 'keywords',
    ];
}
