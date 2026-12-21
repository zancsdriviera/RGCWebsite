<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrillContent extends Model
{
    protected $table = 'grill_contents';

    protected $fillable = [
        'carousel_images',
        'menu_items',
        'menu_categories',
        'gallery_images', // NEW: for horizontal gallery
    ];

    protected $casts = [
        'carousel_images' => 'array',
        'menu_items' => 'array', // each item: ['name'=>'','description'=>'','image'=>'path.jpg', 'category_id'=>'1']
        'menu_categories' => 'array',
        'gallery_images' => 'array',
    ];
}