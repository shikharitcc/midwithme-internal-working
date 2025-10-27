<?php

namespace Appetiser\Auth\Tests\Feature\Controllers\V1;

use App\Enums\UserType;
use App\Events\AddChecklistToUserEvent;
use App\Models\Mum;
use App\Models\StudentMidwife;
use App\Models\WhitelistEmail;
use App\Services\HubSpotService;
use Appetiser\Auth\Models\User;
use Appetiser\Auth\Notifications\VerifyEmail as VerifyEmailNotification;
use Appetiser\Auth\Notifications\VerifyPhoneNumber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

class RegisterControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;
    /**
     * @var \App\Services\HubspotService|\PHPUnit\Framework\MockObject\MockObject
     */
    protected $hubspot;


    protected function setUp(): void
    {
        parent::setUp();

        // This runs before each test
        $this->hubspot = $this->createMock(HubSpotService::class);
        config(['services.hubspot.access_key' => 'test_key']);
        config(['services.hubspot.enabled' => false]);

        // Bind the mock into Laravel’s container
        $this->app->instance(HubSpotService::class, $this->hubspot);
    }

    /**
     * @group AuthModule
     */
    public function testUserStudentMidwifeCanRegisterWithEmail(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn = $this->faker->firstName,
            'last_name' => $ln = $this->faker->lastName,
            'email' => $em = $this->faker->email,
            'password' => 'Password123#',
            'password_confirmation' => 'Password123#',
            'role' => UserType::STUDENT_MIDWIFE,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'access_token',
                    'token_type',
                    'expires_in',
                    'user' => [
                        'id',
                        'first_name',
                        'last_name',
                        'email',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ])
            ->assertJson([
                'data' => [
                    'user' => [
                        'first_name' => $fn,
                        'last_name' => $ln,
                        'email' => $em,
                    ],
                ],
            ]);

        $user = (resolve(config('auth.providers.users.model')))::whereEmail($em)->first();

        $this->assertDatabaseHas('users', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => $em,
            'accountable_type' => (new StudentMidwife)->getMorphClass(),
        ]);

        // token must be auto created
        $this->assertNotNull($user->email_verification_code);

        Notification::assertSentTo(
            $user,
            VerifyEmailNotification::class,
            function ($notification) use ($user) {
                $notifier = $notification->toMail($user);

                return $notifier->user === $user;
            }
        );
    }

    public function testUserMumCanRegisterWithEmail(): void
    {
        Event::fake([AddChecklistToUserEvent::class]);
        Event::assertNotDispatched(AddChecklistToUserEvent::class);
        Notification::fake();
        Notification::assertNothingSent();

        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn = $this->faker->firstName,
            'last_name' => $ln = $this->faker->lastName,
            'email' => $em = $this->faker->email,
            'password' => 'Password123#',
            'password_confirmation' => 'Password123#',
            'role' => UserType::MUM,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'access_token',
                    'token_type',
                    'expires_in',
                    'user' => [
                        'id',
                        'first_name',
                        'last_name',
                        'email',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ])
            ->assertJson([
                'data' => [
                    'user' => [
                        'first_name' => $fn,
                        'last_name' => $ln,
                        'email' => $em,
                    ],
                ],
            ]);

        $user = (resolve(config('auth.providers.users.model')))::whereEmail($em)->first();

        $this->assertDatabaseHas('users', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => $em,
            'accountable_type' => (new Mum)->getMorphClass(),
        ]);

        // token must be auto created
        $this->assertNotNull($user->email_verification_code);

        Notification::assertSentTo(
            $user,
            VerifyEmailNotification::class,
            function ($notification) use ($user) {
                $notifier = $notification->toMail($user);

                return $notifier->user === $user;
            }
        );

        Event::assertDispatched(function (AddChecklistToUserEvent $event) use ($user) {
            return $event->data->id === $user->accountable_id;
        });
    }

    /**
     * @group AuthModule
     */
    public function testUserCanRegisterWithPhoneNumber(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn = $this->faker->firstName,
            'last_name' => $ln = $this->faker->lastName,
            'phone_number' => $pn = '639123456789',
            'password' => $pw = 'Password123#',
            'password_confirmation' => 'Password123#',
            'otp' => '00000',
            'role' => UserType::STUDENT_MIDWIFE,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'access_token',
                    'token_type',
                    'expires_in',
                    'user' => [
                        'id',
                        'first_name',
                        'phone_number',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ])
            ->assertJson([
                'data' => [
                    'user' => [
                        'first_name' => $fn,
                        'last_name' => $ln,
                        'phone_number' => $pn,
                    ],
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'first_name' => $fn,
            'last_name' => $ln,
            'phone_number' => $pn,
        ]);

        $user = User::wherePhoneNumber($pn)->first();

        // token must be auto created
        $this->assertNotNull($user->phone_number_verification_code);

        Notification::assertSentTo($user, VerifyPhoneNumber::class);
    }

    /**
     * @group AuthModule
     */
    public function testValidateEmailOnUserRegistration(): void
    {
        $user = User::factory()->create();
        $fn = $this->faker->name;
        $ln = $this->faker->name;
        $pw = 'Password123#';

        // no email field
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['email'],
            ]);

        // empty email
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => '',
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['email'],
            ]);

        // invalid email format
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => 'not_an_email',
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['email'],
            ]);

        // invalid email length
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => Str::random(256).'@mail.com',
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['email'],
            ]);

        // email already existed
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => $user->email,
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['email'],
            ]);

        // empty role
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => $user->email,
            'password' => $pw,
            'password_confirmation' => $pw,
            'role' => '',
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['role'],
            ]);

        // invalid role
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => $user->email,
            'password' => $pw,
            'password_confirmation' => $pw,
            'role' => 'another_role',
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['role'],
            ]);
    }

    /**
     * @group AuthModule
     */
    public function testValidatePhoneOnUserRegistration(): void
    {
        $user = User::factory()->create(['phone_number' => '6394512300755', 'email' => null]);
        $fn = $this->faker->name;
        $ln = $this->faker->name;
        $pw = 'Password123#';

        // no phone_number field
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['phone_number'],
            ]);

        // empty phone_number
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'phone_number' => '',
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['phone_number'],
            ]);

        // invalid phone_number format
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'phone_number' => 'not_a_valid_phone_number',
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['phone_number'],
            ]);

        // invalid phone_number length
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'phone_number' => Str::random(256),
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['phone_number'],
            ]);

        // phone_number already existed
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'phone_number' => $user->phone_number,
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['phone_number'],
            ]);
    }

    /**
     * @skip
     *
     * @group AuthModule
     */
    public function validateFullNameOnUserRegistration(): void
    {
        $user = User::factory()->create();
        $em = $this->faker->email;
        $pw = 'Password123#';

        // no first name field
        $this->json('POST', '/api/v1/auth/register', [
            'email' => $em,
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['first_name', 'last_name'],
            ]);

        // empty first name
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => '',
            'last_name' => '',
            'email' => $em,
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['first_name', 'last_name'],
            ]);

        // invalid first name length
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => Str::random(256),
            'last_name' => Str::random(256),
            'email' => $em,
            'password' => $pw,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['first_name', 'last_name'],
            ]);
    }

    /**
     * @group AuthModule
     */
    public function testValidatePasswordOnUserRegistration(): void
    {
        $user = User::factory()->create();
        $em = $this->faker->email;
        $fn = $this->faker->name;
        $ln = $this->faker->name;
        $pw = 'Password123#';

        // no password field
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => $em,
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['password'],
            ]);

        // empty password
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => $em,
            'password' => '',
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['password'],
            ]);

        // invalid password length
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => $em,
            'password' => Str::random(7),
            'password_confirmation' => $pw,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['password'],
            ]);

        // password confirmation fail
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn,
            'last_name' => $ln,
            'email' => $em,
            'password' => $pw,
            'password_confirmation' => 'not_equal_to_password',
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['password'],
            ]);
    }

    /**
     * @group AuthModule
     */
    public function testUserCannotRegisterWithoutWhitelistedEmailOnBetaEnabled(): void
    {
        config(['app.beta_production' => true]);

        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $fn = $this->faker->firstName,
            'last_name' => $ln = $this->faker->lastName,
            'email' => $em = $this->faker->email,
            'password' => 'Password123#',
            'password_confirmation' => 'Password123#',
            'role' => UserType::STUDENT_MIDWIFE,
        ])
            ->assertUnprocessable()
            ->assertJson([
                'message' => 'This email is not registered for beta testing. Please try again.',
            ]);

        config(['app.beta_production' => false]);
    }

    /**
     * @group AuthModule
     */
    public function testUserCanRegisterWithEmailWhitelistedOnBetaEnabled(): void
    {
        config(['app.beta_production' => true]);

        $email = $this->faker->email;

        WhitelistEmail::updateOrCreate([
            'email' => $email,
        ]);

        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $email,
            'password' => 'Password123#',
            'password_confirmation' => 'Password123#',
            'role' => UserType::STUDENT_MIDWIFE,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'access_token',
                    'user',
                ],
            ]);

        config(['app.beta_production' => false]);
    }
}
