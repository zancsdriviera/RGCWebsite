<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerPageSetting extends Model
{
    protected $table = 'career_page_settings';

    protected $fillable = [
        'application_url',
    ];
}