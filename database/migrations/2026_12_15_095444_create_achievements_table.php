<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('unit');
            $table->string('title');
            $table->string('level');
            $table->string('year', 4);
            $table->string('category');
            $table->string('image_path')->nullable();
            $table->text('description');
            $table->date('published_at')->nullable();
            $table->string('status')->default('published');
            $table->timestamps();

            $table->index(['level', 'published_at']);
            $table->index('year');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
