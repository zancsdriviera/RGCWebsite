<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImageKitFile extends Model
{
    protected $table = 'imagekit_files';

    protected $fillable = [
        'file_id',
        'url',
        'folder',
    ];
}