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
        Schema::create('mum_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mum_id');
            $table->unsignedBigInteger('checklist_id');
            $table->boolean('done')->default(false);
            $table->timestamps();
            $table->foreign('mum_id')->references('id')->on('mums')->onDelete('cascade');
            $table->foreign('checklist_id')->references('id')->on('checklists')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mum_checklists');
    }
};
