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
        Schema::create('capsule_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId("capsule_entry_id")->nullable()->constrained("capsule_entries")->cascadeOnDelete();
            $table->foreignId("capsule_id")->constrained("capsules")->cascadeOnDelete();
            $table->foreignId("user_id")->constrained("users")->cascadeOnDelete();
            $table->unsignedBigInteger("size");
            $table->string("attachment_name");
            $table->string("path");
            $table->timestamps();
            $table->index("capsule_id");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capsule_attachments');
    }
};
