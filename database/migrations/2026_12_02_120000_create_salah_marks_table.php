<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salah_marks', function (Blueprint $table) {
            $table->id();
            $table->string('day_label');
            $table->date('prayed_on')->nullable();
            $table->string('fajr_state');
            $table->string('dhuhr_state');
            $table->string('asr_state');
            $table->string('maghrib_state');
            $table->string('isha_state');
            $table->unsignedInteger('on_time_count')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salah_marks');
    }
};
