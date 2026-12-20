<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipCommitteeMember extends Model
{
    protected $fillable = [
        'position',
        'name',
        'sort_order',
    ];
}
