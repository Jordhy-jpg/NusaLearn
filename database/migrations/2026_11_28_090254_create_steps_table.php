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
        Schema::create('steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_material_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('title');
            $table->unsignedInteger('order');
            $table->text('body')->nullable();
            $table->string('image_path')->nullable();
            $table->string('video_url')->nullable();
            $table->text('question_prompt')->nullable();
            $table->json('options')->nullable();
            $table->unsignedTinyInteger('correct_option_index')->nullable();
            $table->text('explanation')->nullable();
            $table->timestamps();

            $table->index(['learning_material_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('steps');
    }
};
