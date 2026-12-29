<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapsuleAttachment extends Model
{
    protected $fillable = [
        "capsule_id",
        "user_id",
        "capsule_entry_id",
        "size",
        "attachment_name",
        "path",
    ];

    public function capsule(): BelongsTo {
        return $this->belongsTo(Capsule::class, "capsule_id");
    }
}
