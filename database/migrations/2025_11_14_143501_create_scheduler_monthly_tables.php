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
        Schema::create('scheduler_monthly_tables', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('template_id');
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time');
            $table->string('days');
            $table->dateTime('next_run');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheduler_monthly_tables');
    }
};
