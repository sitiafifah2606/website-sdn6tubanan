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
        Schema:: create('prestasi', function(Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->string('level');
            $table->string('winner');
            $table->date('achievement_date');
            $table->string('photo')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('prestasi');
    }
};
