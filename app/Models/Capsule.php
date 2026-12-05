<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\models\User;

class Capsule extends Model
{
    protected $fillable = [
        "title",
        "body",
        "open_date",
        "status",
        "owner_id",
    ];

    public function owner() {
        return $this->belongsTo(User::class, "owner_id");
    }
}
