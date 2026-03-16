<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->foreignId('review_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->string('platform');
            $table->string('external_review_id')->nullable();
            $table->string('author_name')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('content')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();

            $table->unique(['platform', 'external_review_id']);
            $table->index(['location_id', 'reviewed_at']);
            $table->index(['location_id', 'replied_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
