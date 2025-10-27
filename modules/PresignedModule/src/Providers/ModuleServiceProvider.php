<?php

namespace Appetiser\PreSigned\Providers;

use Appetiser\PreSigned\Services\AWS\AwsS3Client;
use Aws\S3\S3Client;
use Illuminate\Console\Scheduling\Schedule;
use Konekt\Concord\BaseBoxServiceProvider;

class ModuleServiceProvider extends BaseBoxServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->singleton(AwsS3Client::class, function () {
            $s3Client = new S3Client([
                'region' => config('filesystems.disks.s3.region'),
                'version' => 'latest',
                'signature_version' => 'v4',
                'credentials' => [
                    'key' => config('filesystems.disks.s3.key'),
                    'secret' => config('filesystems.disks.s3.secret'),
                ],
            ]);

            return new AwsS3Client($s3Client);
        });

        $this->commands([
            \Appetiser\PreSigned\Console\Commands\PurgeStaleUnassignedMedia::class,
        ]);
    }

    public function boot(): void
    {
        parent::boot();

        $this->app->booted(function () {
            $schedule = $this->app->make(Schedule::class);
            $schedule->command('media:purge-stale-unassigned --no-confirm -q')
                ->daily();
        });
    }
}
