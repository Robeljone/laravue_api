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
        Schema::create('interaction_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('int_id');
            $table->foreignId('form_id');
            $table->string('question');
            $table->string('answer');
            $table->foreignId('cuid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interaction_details');
    }
};
