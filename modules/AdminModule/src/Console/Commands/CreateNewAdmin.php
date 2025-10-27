<?php

namespace Appetiser\Admin\Console\Commands;

use Appetiser\Admin\Enums\AdminRole;
use Appetiser\Admin\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Foundation\Testing\WithFaker;

use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\table;
use function Laravel\Prompts\text;

class CreateNewAdmin extends Command
{
    use WithFaker;

    protected $signature = 'admin:new
                            {email? : Admin user email}
                            {password? : Admin user password}';

    protected $description = 'Create new admin user';

    public function handle()
    {
        $email = $this->argument('email');
        $password = $this->argument('password');

        $name = text(
            label: 'What is the admin name',
            required: 'Admin email is required.',
            default: 'CMS Admin'
        );

        $email = text(
            label: 'What is the admin email?',
            placeholder: 'E.g. admin@appetiser.com.au',
            required: 'Admin email is required.',
            default: $email ?? '',
        );

        $role = select(
            'What role should the admin have?',
            AdminRole::asSelectArray(),
            default: AdminRole::SUPER_ADMIN,
        );

        if (blank($password)) {
            $password = password(
                label: 'What is the admin password?',
                placeholder: 'Admin password',
                hint: 'Leave blank to generate random password'
            );
        }

        $password = ! blank($password) ? $password : str()->random(10);

        $admin = $this->updateAdminRecord($email, $name, $password);

        if ($role) {
            $admin->syncRoles([$role]);
        }

        table(
            ['Name', 'Email', 'Role', 'Password'],
            [[$name, $email, AdminRole::getDescription($role), $password]]
        );
    }

    private function updateAdminRecord($email, $name, $password): Admin
    {
        return Admin::updateOrCreate(['email' => $email], [
            'name' => $name,
            'password' => bcrypt($password),
        ]);
    }
}
