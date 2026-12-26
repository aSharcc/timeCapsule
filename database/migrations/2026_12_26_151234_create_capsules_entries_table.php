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
        Schema::create('capsules_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId("capsule_id")->constrained("capsules")->cascadeOnDelete();
            $table->foreignId("user_id")->constrained("users")->cascadeOnDelete();
            $table->text("body");
            $table->timestamp("created_at");
        });
    }

    protected $casts = [
        "created_at" => "datetime",
    ];

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capsules_entries');
    }
};
