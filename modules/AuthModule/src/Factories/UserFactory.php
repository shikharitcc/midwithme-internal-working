<?php

namespace Appetiser\Auth\Factories;

use App\Contracts\Test\LocationBuilderInterface;
use App\Models\UserActivityLog;
use Appetiser\Auth\Enums\Role;
use Appetiser\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => Str::random().$this->faker->unique()->safeEmail,
            'phone_number' => '639'.mt_rand(1000000000, 9999999999),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
            'primary_username' => 'email',
        ];
    }

    public function admin(): UserFactory
    {
        return $this->afterCreating(
            function (User $user) {
                $user->syncRoles(Role::ADMIN);
            }
        );
    }

    public function mum(): UserFactory
    {
        return $this->afterCreating(
            function (User $user) {
                $user->syncRoles(Role::MUM);

                $accountable = $user->generateAccountable(Role::MUM);

                $accountable->account()->save($user);

                $user->setNotificationSettings();
            }
        );
    }

    public function studentMidwife(): UserFactory
    {
        return $this->afterCreating(
            function (User $user) {
                $user->syncRoles(Role::STUDENT_MIDWIFE);

                $accountable = $user->generateAccountable(Role::STUDENT_MIDWIFE);

                $accountable->account()->save($user);

                $user->setNotificationSettings();
            }
        );
    }

    public function withInterests(array $interestIds): UserFactory
    {
        return $this->afterCreating(
            function (User $user) use ($interestIds) {
                $user->setUserInterests($interestIds);
            }
        );
    }

    public function withLocation(LocationBuilderInterface $locationInterface): UserFactory
    {
        return $this->afterCreating(
            function (User $user) use ($locationInterface) {
                $user->accountable->setLocation(
                    latitude: $locationInterface->getLatitude(),
                    longitude: $locationInterface->getLongitude(),
                    location: $locationInterface->build()
                );
            }
        );
    }

    public function withMumDueDate(string $dueDate): UserFactory
    {
        return $this->afterCreating(
            function (User $user) use ($dueDate) {
                $user->accountable->setDueDate($dueDate);
            }
        );
    }

    public function withMumHospital(?int $hospitalId = null, bool $isHomeBirth = false, ?int $homeBirthAffiliatedHospitalId = null): UserFactory
    {
        return $this->afterCreating(
            function (User $user) use ($hospitalId, $isHomeBirth, $homeBirthAffiliatedHospitalId) {
                $user->accountable->setHospital(
                    selectedBirthHospitalId: $hospitalId,
                    isHomeBirth: $isHomeBirth,
                    selectedHomeBirthAffiliatedHospitalId: $homeBirthAffiliatedHospitalId
                );
            }
        );
    }

    public function withStudentMidwifeHospitals(array $hospitalIds): UserFactory
    {
        return $this->afterCreating(
            function (User $user) use ($hospitalIds) {
                $user->accountable->setStudentMidwifeHospitals($hospitalIds);
            }
        );
    }

    public function withStudentMidwifeTravelRadius(int $travelRadius): UserFactory
    {
        return $this->afterCreating(
            function (User $user) use ($travelRadius) {
                $user->accountable->update([
                    'can_travel_up_to_radius' => $travelRadius,
                ]);
            }
        );
    }

    public function withActivityLogs(int $count): UserFactory
    {
        return $this->afterCreating(
            function (User $user) use ($count) {
                UserActivityLog::factory($count)->create([
                    'accountable_id' => $user->id,
                    'accountable_type' => $user->getMorphClass(),
                ]);
            }
        );
    }

    public function withSubscription(string $status = 'active')
    {
        return $this->afterCreating(
            function (User $user) use ($status) {
                $user->subscriptions()->firstOrCreate([
                    'name' => 'default'
                ], [
                    'stripe_id' => Str::random(10),
                    'stripe_status' => $status,
                    'stripe_price' => 'price_1L2Bt3H1z5fJ7tQJ1J2J2J2J',
                    'quantity' => 1,
                ]);
            }
        );
    }
}
