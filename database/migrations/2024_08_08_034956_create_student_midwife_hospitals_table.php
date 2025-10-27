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
        Schema::create('student_midwife_hospitals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_midwife_id');
            $table->unsignedBigInteger('hospital_id');
            $table->timestamps();

            $table->foreign('student_midwife_id')->references('id')->on('student_midwives')->onDelete('cascade');
            $table->foreign('hospital_id')->references('id')->on('hospitals')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_midwife_hospitals');
    }
};
