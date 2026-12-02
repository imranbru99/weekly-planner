<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('week_slots', function (Blueprint $table) {
            $table->id();
            $table->string('week_theme');
            $table->string('day_name');
            $table->string('block');
            $table->boolean('done')->default(false);
            $table->text('review')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('week_slots');
    }
};
