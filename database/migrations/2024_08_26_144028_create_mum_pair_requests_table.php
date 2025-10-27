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
        Schema::create('mum_pair_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('channel_id');
            $table->unsignedBigInteger('mum_id');
            $table->unsignedBigInteger('student_midwife_id');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();

            // $table->foreign('channel_id')->references('id')->on('chat_channels')->onDelete('cascade');
            $table->foreign('mum_id')->references('id')->on('mums')->onDelete('cascade');
            $table->foreign('student_midwife_id')->references('id')->on('student_midwives')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mum_pair_requests');
    }
};
