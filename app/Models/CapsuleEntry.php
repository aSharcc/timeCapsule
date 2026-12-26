<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapsuleEntry extends Model
{
    protected $fillable = [
        "capsule_id",
        "user_id",
        "body",
        "created_at"
    ];
}
