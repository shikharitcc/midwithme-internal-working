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
        Schema::create('mum_pregnancies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mum_id');
            $table->date('labor_due_date');
            $table->timestamps();

            $table->foreign('mum_id')->references('id')->on('mums')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mum_pregnancies');
    }
};
