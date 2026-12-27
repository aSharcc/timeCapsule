<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("capsule_members", function (Blueprint $table) {
            $table->id();
            $table->foreignId("capsule_id")->constrained("capsules")->cascadeOnDelete();
            $table->foreignId("user_id")->constrained("users")->cascadeOnDelete();
            $table->string("role")->default("member");
            $table->string("invite_status")->default("pending");
            $table->timestamp("invite_notified_at")->nullable();
            $table->timestamp("unlocked_at")->nullable();
            $table->timestamp("unlock_notified_at")->nullable();
            $table->timestamps();

            $table->unique(['capsule_id', 'user_id']);
        });
    }

    protected $casts = [
        "unlocked_at" => "datetime",
        "invite_notified_at" => "datetime",
        "unlock_notified_at" => "datetime"
    ];

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capsule_members');
    }
};
