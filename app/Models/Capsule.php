<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class Capsule extends Model
{
    protected $fillable = [
        "title",
        "body",
        "open_date",
        "owner_id",
        "unlock_notified_at",
        "invite_token",
        "is_group"
    ];

    protected $casts = [
        "open_date"=> "date",
        "unlock_notified_at"=> "datetime",
        "is_group" => "boolean"
    ];

    public function owner() {
        return $this->belongsTo(User::class, "owner_id");
    }

    public function attachments() {
        return $this->hasMany(CapsuleAttachment::class);
    }

    public function members() {
        return $this->hasMany(CapsuleMember::class);
    }

    public function memberUsers(): BelongsToMany {
        return $this->belongsToMany(User::class, "capsule_members")->withPivot(["role", "invite_status", "unlocked_at", "unlock_notified_at"])->withTimestamps();
    }

    public function entries() {
        return $this->hasMany(CapsuleEntry::class);
    }

    public function userMembership() {
        return $this->hasOne(CapsuleMember::class)->where("user_id", Auth::id());
    }

    public function memberRole(int $user_id) : string { // is owner or member or neither
        if ($user_id === (int) $this->owner_id) { return "owner"; }
        elseif ($this->members()->where("invite_status", "accepted")->where("user_id", $user_id)->where("invite_status", "pending")->exists()) { return "invitee"; }
        elseif ($this->members()->where("invite_status", "accepted")->where("user_id", $user_id)->where("invite_status", "accepted")->exists()) { return "member"; }
        else { return ""; }
    }

    // this took me a whole hour
    public function scopeForUser(Builder $query, int $user_id) : Builder { // returns all capsules where the user is involved with
        $memberCapsules = CapsuleMember::where("user_id", $user_id)->where("invite_status", "accepted")->pluck("capsule_id");
        
        return $query->where(function (Builder $q) use ($user_id, $memberCapsules) {
            $q->where("owner_id", $user_id)->orWhereIn("id", $memberCapsules);
        });
    }
}
