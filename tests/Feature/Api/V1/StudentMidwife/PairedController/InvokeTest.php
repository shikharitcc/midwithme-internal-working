<?php

namespace Tests\Feature\Api\V1\StudentMidwife\PairedController;

use App\Models\Hospital;
use App\Models\Mum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Api\V1\BaseTestCase;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;

class InvokeTest extends BaseTestCase
{
    use RefreshDatabase;
    use WithFakeMumPairRequest;

    /**
     * @group mum_pair_request
     * @group mum_pair_request.student_midwife.paired
     */
    public function test_student_midwife_access_paired_mum_pair_requests(): void
    {
        $hospital = Hospital::inRandomOrder()->first();

        $firstMumUser = $this->createMumUser();
        $secondMumUser = $this->createMumUser();

        /** @var Mum $firstMum */
        $firstMum = $firstMumUser->accountable;
        $firstMum->setDueDate(now()->addMonth(6));
        $firstMum->setHospital(
            selectedBirthHospitalId: $hospital->id
        );

        /** @var Mum $secondMum */
        $secondMum = $secondMumUser->accountable;
        $secondMum->setDueDate(now()->addMonth(6));
        $secondMum->setHospital(
            isHomeBirth: true,
            selectedHomeBirthAffiliatedHospitalId: $hospital->id
        );

        $studentMidwifeUser = $this->createStudentMidwifeUser(actingAs: true);

        $this->actingAs($studentMidwifeUser);

        $firstPairRequest = $this->createMumPairRequest($firstMumUser, $studentMidwifeUser);
        $firstPairRequest->accept($studentMidwifeUser);

        $this->travel(-1)->day();

        $secondPairRequest = $this->createMumPairRequest($secondMumUser, $studentMidwifeUser);
        $secondPairRequest->accept($studentMidwifeUser);

        $this->travelBack();

        $this->getJson('/api/v1/student-midwives/mums/paired')
            ->assertOk()
            ->assertJson([
                'data' => [
                    [
                        'id' => $firstPairRequest->id,
                        'channel_id' => $firstPairRequest->channel_id,
                        'mum_id' => $firstMum->id,
                        'student_midwife_id' => $studentMidwifeUser->accountable->id,
                    ],
                    [
                        'id' => $secondPairRequest->id,
                        'channel_id' => $secondPairRequest->channel_id,
                        'mum_id' => $secondMum->id,
                        'student_midwife_id' => $studentMidwifeUser->accountable->id,
                    ],
                ],
            ])
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'channel_id',
                        'mum' => [
                            'account' => [
                                'avatar',
                            ],
                            'mum_pregnancy' => [
                                'birth_hospital',
                                'home_birth_affiliated_hospital',
                            ],
                        ],
                    ],
                ],
            ]);
    }
}
