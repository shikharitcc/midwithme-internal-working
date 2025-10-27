<?php

namespace Appetiser\PreSigned\Jobs;

use Appetiser\Media\Models\Media;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class CleanupOldUnassignedFiles implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $staleAge = config('appetiser.pre_signed.stale_unassigned_media_age');

        Media::where('updated_at', '<', now()->sub($staleAge))
            ->where('updated_at', '=', DB::raw('created_at'))
            ->whereCollectionName('unassigned')
            ->delete();
    }
}
