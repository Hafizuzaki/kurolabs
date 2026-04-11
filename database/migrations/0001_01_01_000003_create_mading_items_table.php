<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mading_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['sticky_note', 'story', 'image', 'text', 'drawing']);
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->json('canvas_data')->nullable();
            $table->string('image_path', 500)->nullable();
            $table->enum('status', ['published', 'draft', 'flagged', 'removed'])->default('published');
            $table->integer('position_x')->default(0);
            $table->integer('position_y')->default(0);
            $table->integer('width')->default(200);
            $table->integer('height')->default(200);
            $table->integer('z_index')->default(1);
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id');
            $table->index('status');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mading_items');
    }
};
