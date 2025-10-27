<?php

namespace Appetiser\Location\Support;

class ComposerScripts
{
    public static function createDefaultDirectories(): void
    {
        $directories = [
            'Actions',
            'Console/Commands',
            'Contracts',
            'Enums',
            'Events',
            'Exceptions',
            'Factories',
            'Http/Controllers/V1',
            'Http/Middleware',
            'Http/Requests',
            'Http/Resources',
            'Jobs',
            'Listeners',
            'Mail',
            'Middleware',
            'Models',
            'Notifications',
            'Observers',
            'Providers',
            'resources/database/migrations',
            'resources/database/seeds',
            'resources/lang',
            'resources/views/emails',
            'Rules',
            'Tests/Feature',
            'Tests/Unit',
        ];

        foreach ($directories as $directory) {
            $dirPath = 'src/'.$directory;

            if (file_exists($dirPath)) {
                continue;
            }

            mkdir($dirPath, 0777, true);
        }

        echo 'Successfully created Laravel default directories.';
    }
}
