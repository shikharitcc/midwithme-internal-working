<?php

namespace App\Services;

use HubSpot\Client\Crm\Contacts\ApiException;
use Illuminate\Support\Facades\Log;
use HubSpot\Client\Crm\Contacts\Api\BasicApi;
use HubSpot\Client\Crm\Contacts\Model\SimplePublicObjectInput;
use HubSpot\Client\Crm\Contacts\Model\SimplePublicObjectInputForCreate;

class HubSpotService
{
    protected $client;

    public function __construct(BasicApi $client)
    {
        $this->client = $client;
    }

    public function getContactByEmail(string $email): ?string
    {
        try {
            $contact = $this->client->getById($email, ['email'], null, null, false, 'email');

            return $contact->getId();
        } catch (\HubSpot\Client\Crm\Contacts\ApiException $e) {
            if ($e->getCode() === 404) {
                return null;
            }

            Log::error("Failed to fetch contact by email: {$e->getMessage()}");
            return null;
        }
    }


    public function updateContact(array $contactData, string $contactId)
    {
        try {
            $contactInput  = new SimplePublicObjectInput();
            $contactInput->setProperties(properties: [
                'firstname' => $contactData['firstname'] ?? null,
                'lastname' => $contactData['lastname'] ?? null,
                'email' => $contactData['email'] ?? null,
                'hs_marketable_status' => true,
                'preferred_name' => $contactData['preferred_name'] ?? null,
                'user_group' => isset($contactData['role']) ? ($contactData['role'] === 'mum' ? 'mum' : 'smw') : null,
                'sign_up_date' => $contactData['sign_up_date'] ?? null,
                'profile_started_date' => $contactData['profile_started_date'] ?? null,
                'profile_completion_date' => $contactData['profile_completion_date'] ?? null,
            ]);
            return $this->client->update($contactId, $contactInput);
        } catch (ApiException $e) {
            return $e->getMessage();
        }
    }
    public function createContact(array $contactData, ?bool $noSMW = false)
    {
        try {
            $contactInput  = new SimplePublicObjectInputForCreate();
            $contactInput->setProperties([
                'firstname' => $contactData['firstname'] ?? null,
                'lastname' => $contactData['lastname'] ?? null,
                'email' => $contactData['email'] ?? null,
                'hs_marketable_status' => true,
                'preferred_name' => $contactData['preferred_name'] ?? null,
                'sign_up_date' => $contactData['sign_up_date'] ?? null,
                'profile_started_date' => $contactData['profile_started_date'] ?? null,
                'profile_completion_date' => $contactData['profile_completion_date'] ?? null,
                'user_group' => $noSMW ? 'MUM-NO SMWs' : (isset($contactData['role']) ? ($contactData['role'] === 'mum' ? 'mum' : 'smw') : null),
            ]);
            $response = $this->client->create($contactInput);

            return $response->getId();
        } catch (ApiException $e) {
            return $e->getMessage();
        }
    }
    public function deleteContact(string $contactId)
    {
        try {
            $this->client->archive($contactId);

            return true;
        } catch (ApiException $e) {
            if ($e->getCode() === 404) {
                return true;
            }
            return $e->getMessage();
        }
    }
}
