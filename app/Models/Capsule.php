<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\eloquent\Relations\HasMany;

class Capsule extends Model
{
    protected $fillable = [
        "title",
        "body",
        "open_date",
        "status",
        "owner_id",
        "unlock_notified_at"
    ];

    public function owner() {
        return $this->belongsTo(User::class, "owner_id");
    }

    public function attachments() {
        return $this->hasMany(CapsuleAttachments::class);
    }
}
