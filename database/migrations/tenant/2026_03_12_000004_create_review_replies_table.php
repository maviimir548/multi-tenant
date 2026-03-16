<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->string('status')->default('draft');
            $table->timestamp('posted_at')->nullable();
            $table->string('external_reply_id')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->index(['review_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_replies');
    }
};
