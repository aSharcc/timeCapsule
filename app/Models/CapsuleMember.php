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
        "invite_notified_at",
        "unlocked_at",
        "unlock_notified_at"
    ];

    public function membershipCapsule() {
        return $this->belongsTo(Capsule::class, "capsule_id");
    }

    public function user() {
        return $this->belongsTo(User::class, "user_id");
    }
}
