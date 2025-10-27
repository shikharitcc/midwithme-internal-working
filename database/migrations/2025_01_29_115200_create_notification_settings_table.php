<?php

use App\Enums\UserType;
use Database\Seeders\NotificationSettingSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->enum('type', [UserType::MUM, UserType::STUDENT_MIDWIFE])->nullable();
            $table->timestamps();
        });

        Artisan::call('db:seed', [
            '--class' => NotificationSettingSeeder::class,
            '--force' => true
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('notification_settings');

        Schema::enableForeignKeyConstraints();
    }
};
