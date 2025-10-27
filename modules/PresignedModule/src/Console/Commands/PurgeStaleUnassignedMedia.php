<?php

namespace Appetiser\PreSigned\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PurgeStaleUnassignedMedia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:purge-stale-unassigned
                            {--no-confirm : Proceed with purging stale unassigned media without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete all stale unassigned media/uploads';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $staleAge = config('appetiser.pre_signed.stale_unassigned_media_age');
        $confirm = ! $this->option('no-confirm');

        if ($confirm) {
            $count = Media::where('updated_at', '<', now()->sub($staleAge))
                ->where('updated_at', '=', DB::raw('created_at'))
                ->whereCollectionName('unassigned')
                ->count();

            if ($count < 1) {
                $this->line('Nothing to purge.');

                return;
            }

            if (! $this->confirm("Found {$count} stale unassigned media that is older than {$staleAge}. Proceed?")) {
                return;
            }
        }

        $this->line('Purging ...');

        Media::where('updated_at', '<', now()->sub($staleAge))
            ->where('updated_at', '=', DB::raw('created_at'))
            ->whereCollectionName('unassigned')
            ->delete();

        $this->line("\nDONE.");
    }
}
