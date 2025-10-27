<?php

namespace Appetiser\Auth\Http\Controllers\V1\AccountSettings\DeleteAccountController;

use App\Models\Hospital;
use App\Models\Interest;
use App\Models\Mum;
use App\Models\StudentMidwife;
use App\Services\HubSpotService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\Api\V1\BaseTestCase;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;

class InvokeTest extends BaseTestCase
{
    use RefreshDatabase;
    use WithFakeMumPairRequest;

    private string $password;

    private string $dueDate;

    private Hospital $hospital;

    private Interest $firstInterest;

    private Interest $secondInterest;

    private array $location;

    /**
     * @var \App\Services\HubspotService|\PHPUnit\Framework\MockObject\MockObject
     */
    protected $hubspot;

    public function setUp(): void
    {
        parent::setUp();

        $this->password = 'password';
        $this->dueDate = Carbon::now()->addMonth(4)->startOfDay()->toISOString();
        $this->hospital = Hospital::inRandomOrder()->first();

        $this->firstInterest = Interest::find(1);
        $this->secondInterest = Interest::find(2);

        $this->location = [
            'address' => 'Spicy Vegetarian Food in Sydney, Australia',
            'place_id' => 'ChIJs5ydyTiuEmsR0fRSlU0C7k0',
            'latitude' => -33.8670522,
            'longitude' => 151.1957362,

            'line1' => 'Brisbane St',
            'line2' => null,
            'city' => 'Perth',
            'state' => 'WA',
            'postal_code' => '6000',
        ];

         // This runs before each test
         $this->hubspot = $this->createMock(HubSpotService::class);
         config(['services.hubspot.access_key' => 'test_key']);
         config(['services.hubspot.enabled' => false]);
 
         // Bind the mock into Laravel’s container
         $this->app->instance(HubSpotService::class, $this->hubspot);
    }

    public function test_mum_user_can_be_deleted_successfully(): void
    {
        $mumUser = $this->createMumUser(['password' => Hash::make($this->password)]);

        $studentMidwifeUser = $this->createStudentMidwifeUser();

        /** @var Mum $mum */
        $mum = $mumUser->accountable;

        $mum->setDueDate($this->dueDate);
        $mum->setHospital($this->hospital->id);

        $mum->setLocation($this->location['latitude'], $this->location['longitude'], $this->location);

        $mumUser->setUserInterests([$this->firstInterest->id, $this->secondInterest->id]);

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);

        $this->actingAs($mumUser);

        $token = $this->getVerificationToken($this->password);

        $this->assertDatabaseHas('users', ['id' => $mumUser->id]);
        $this->assertDatabaseHas('mums', ['id' => $mumUser->accountable->id]);
        $this->assertDatabaseHas('model_has_roles', ['model_id' => $mumUser->id]);
        $this->assertDatabaseHas('mum_pregnancies', ['mum_id' => $mumUser->accountable->id]);
        $this->assertDatabaseHas('locations', [
            'locationable_id' => $mumUser->accountable->id,
            'locationable_type' => (new Mum)->getMorphClass(),
        ]);
        $this->assertDatabaseHas('mum_pair_requests', [
            'id' => $mumPairRequest->id,
            'mum_id' => $mumUser->accountable->id,
            'student_midwife_id' => $studentMidwifeUser->accountable->id,
        ]);

        $response = $this->deleteJson('/api/v1/auth/account', [], [
            'Verification-Token' => $token,
        ]);

        $response->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $mumUser->id]);
        $this->assertDatabaseMissing('mums', ['id' => $mumUser->accountable->id]);
        $this->assertDatabaseMissing('model_has_roles', ['model_id' => $mumUser->id]);
        $this->assertDatabaseMissing('mum_pregnancies', ['mum_id' => $mumUser->accountable->id]);
        $this->assertDatabaseMissing('locations', [
            'locationable_id' => $mumUser->accountable->id,
            'locationable_type' => (new Mum)->getMorphClass(),
        ]);
        $this->assertDatabaseMissing('mum_pair_requests', [
            'id' => $mumPairRequest->id,
            'mum_id' => $mumUser->accountable->id,
            'student_midwife_id' => $studentMidwifeUser->accountable->id,
        ]);
    }

    public function test_student_mdiwife_user_can_be_deleted_successfully(): void
    {
        $mumUser = $this->createMumUser();

        $studentMidwifeUser = $this->createStudentMidwifeUser(['password' => Hash::make($this->password)]);

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $studentMidwifeUser->accountable;

        $hospitalIds = [$this->hospital->id];
        $studentMidwife->setStudentMidwifeHospitals($hospitalIds);

        $studentMidwife->setLocation($this->location['latitude'], $this->location['longitude'], $this->location);

        $mumUser->setUserInterests([$this->firstInterest->id, $this->secondInterest->id]);

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);

        $this->actingAs($studentMidwifeUser);

        $token = $this->getVerificationToken($this->password);

        $this->assertDatabaseHas('users', ['id' => $studentMidwifeUser->id]);
        $this->assertDatabaseHas('student_midwives', ['id' => $studentMidwifeUser->accountable->id]);
        $this->assertDatabaseHas('model_has_roles', ['model_id' => $studentMidwifeUser->id]);
        $this->assertDatabaseHas('student_midwife_hospitals', [
            'student_midwife_id' => $studentMidwifeUser->accountable->id,
            'hospital_id' => $this->hospital->id,
        ]);
        $this->assertDatabaseHas('locations', [
            'locationable_id' => $studentMidwifeUser->accountable->id,
            'locationable_type' => (new StudentMidwife)->getMorphClass(),
        ]);
        $this->assertDatabaseHas('mum_pair_requests', [
            'id' => $mumPairRequest->id,
            'mum_id' => $mumUser->accountable->id,
            'student_midwife_id' => $studentMidwifeUser->accountable->id,
        ]);

        $response = $this->deleteJson('/api/v1/auth/account', [], [
            'Verification-Token' => $token,
        ]);

        $response->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $studentMidwifeUser->id]);
        $this->assertDatabaseMissing('student_midwives', ['id' => $studentMidwifeUser->accountable->id]);
        $this->assertDatabaseMissing('model_has_roles', ['model_id' => $studentMidwifeUser->id]);
        $this->assertDatabaseMissing('student_midwife_hospitals', [
            'student_midwife_id' => $studentMidwifeUser->accountable->id,
            'hospital_id' => $this->hospital->id,
        ]);
        $this->assertDatabaseMissing('locations', [
            'locationable_id' => $studentMidwifeUser->accountable->id,
            'locationable_type' => (new StudentMidwife)->getMorphClass(),
        ]);
        $this->assertDatabaseMissing('mum_pair_requests', [
            'id' => $mumPairRequest->id,
            'mum_id' => $mumUser->accountable->id,
            'student_midwife_id' => $studentMidwifeUser->accountable->id,
        ]);
    }

    private function getVerificationToken(string $password): string
    {
        $response = $this->postJson('/api/v1/auth/account/verification-token', [
            'password' => $password,
        ]);

        return $response->json('data.token');
    }
}
