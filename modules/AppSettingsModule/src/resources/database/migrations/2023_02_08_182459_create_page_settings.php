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
        $this->migrator->add('page-settings.privacy', null);
        $this->migrator->add('page-settings.terms_of_service', null);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $this->migrator->delete('page-settings.privacy');
        $this->migrator->delete('page-settings.terms_of_service');
    }
};
