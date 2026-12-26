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
        Schema::create('capsules', function (Blueprint $table) {
            $table->id();
            $table->foreignId("owner_id")->constrained("users")->cascadeOnDelete();
            $table->string("title");
            $table->text("body");
            $table->date("open_date");
            $table->string("status")->default("sealed");
            $table->timestamp("unlock_notified_at")->nullable();
            $table->uuid("invite_token")->default(Str::uuid());
            $table->boolean("is_group")->default(false);
            $table->timestamps();
        });
    }

    protected $casts = [
        "unlock_notified_at" => "datetime",
    ];

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capsules');
    }
};
