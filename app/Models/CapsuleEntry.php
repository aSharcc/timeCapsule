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

    public function creator() {
        return $this->belongsTo(User::class, "user_id");
    }

    public function attachments() {
        return $this->hasMany(CapsuleAttachment::class, "capsule_entry_id");
    }
}
