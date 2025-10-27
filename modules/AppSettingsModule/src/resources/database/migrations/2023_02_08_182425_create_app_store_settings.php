<?php

return new class extends \Spatie\LaravelSettings\Migrations\SettingsMigration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->migrator->add('app-store.store_url', null);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $this->migrator->delete('app-store.store_url');
    }
};
