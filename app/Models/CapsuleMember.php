<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapsuleMember extends Model
{
    protected $fillable = [
        "capsule_id",
        "user_id",
        "role",
        "invite_status",
        "unlocked_at",
        "unlock_notified_at"
    ];
}
