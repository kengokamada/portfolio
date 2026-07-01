<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 120);
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('priority')->default(2);
            $table->string('category', 60);
            $table->date('deadline')->nullable();
            $table->boolean('completed')->default(false);
            $table->timestamps();

            $table->index(['completed', 'deadline']);
            $table->index(['category']);
            $table->index(['priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
