<?php

namespace App\Console\Commands;

use App\Services\HubSpotService;
use Appetiser\Auth\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncOldUsersToHubSpot extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-old-users-to-hub-spot';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync old user accounts (those without a hubspot_contact_id) to HubSpot';

    /**
     * Execute the console command.
     */
    public function handle(HubSpotService $hubspotService)
    {
        $this->info('Starting sync of old user accounts...');

        $users = User::all();

        if ($users->isEmpty()) {
            $this->info('No users found needing sync.');
            return Command::SUCCESS;
        }

        $bar = $this->output->createProgressBar($users->count());
        $bar->start();

        foreach ($users as $user) {
            try {
                $existingContactId = $hubspotService->getContactByEmail($user->email);

                if ($existingContactId) {
                    $hubspotService->updateContact([
                        'email' => $user->email ?? null,
                        'firstname' => $user->first_name ?? null,
                        'lastname' => $user->last_name ?? null,
                        'role' => $user->accountable_type ?? null,
                        'preferred_name' => $user->preferred_name ?? null,
                        'sign_up_date' => $user->created_at ?? null,
                        'profile_started_date' => $user->onboarded_at ?? null,
                        'profile_completion_date' => $user->onboarded_at ?? null,
                    ], $existingContactId);
    
                    $user->hubspot_contact_id = $existingContactId;
                    $user->save();

                    $bar->advance();
                    continue;
                }

                $contactId = $hubspotService->createContact([
                    'email' => $user->email ?? null,
                    'firstname' => $user->first_name ?? null,
                    'lastname' => $user->last_name ?? null,
                    'preferred_name' => $user->preferred_name ?? null,
                    'role' => $user->accountable_type ?? null,
                    'sign_up_date' => $user->created_at ?? null,
                    'profile_started_date' => $user->onboarded_at ?? null,
                    'profile_completion_date' => $user->onboarded_at ?? null,
                ]);

                if ($contactId) {
                    $user->hubspot_contact_id = $contactId;
                    $user->save();
                }
            } catch (\Throwable $e) {
                Log::error("Failed to sync user ID {$user->id}: {$e->getMessage()}");
                $this->error("Error syncing user ID {$user->id}");
            }

            $bar->advance();
        }

        $bar->finish();
        $this->info("\nSync complete.");

        return Command::SUCCESS;
    }
}
