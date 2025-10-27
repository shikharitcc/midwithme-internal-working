# Module Boilerplate

## What?

The reporting module is used for implementing ___ for your baseplate-core laravel application.

## Prerequisites

* baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)
* auth-module (https://gitlab.com/appetiser/baseplate/backend/auth-module)

## Installation


1. Add new entry on `lego-modules.json`.
    ```json
    [
        {
            "name": "AdminModule",
            "description": "Provides admin users and authentication.",
            "repo": "git@gitlab.com:appetiser/baseplate/backend/admin-module.git",
            "doc": "https://gitlab.com/appetiser/baseplate/backend/admin-module/-/blob/main/readme.md"
        }
    ]
    ```

2. Execute `php artisan lego:install AdminModule`.

3. Register the module service provider in config/concord.php
    ```php
    'modules' => [
        \Appetiser\Admin\Providers\ModuleServiceProvider::class,
    ],
    ```

4. Execute `php artisan migrate`.

#
## Usage
- You can add a new admin user using the `php artisan admin:new {email} {password?}` command.
    
    eg. `php artisan admin:new test@cms.com` - will provide a random password or update the password if provided email is existing.
    ```sh
    test@cms.com, LgP0qJRUQn 
    ```

    `php artisan admin:new test@cms.com Cust0mP@sswerd` - will set the password or update the password if provided email is existing.
    ```sh
    test@cms.com, Cust0mP@sswerd
    ```

#
- You can optionally publish the config file with:

    ``` sh
    php artisan vendor:publish --provider="Appetiser\Admin\Providers\ModuleServiceProvider" --tag="admin-config"
    ```
#
- This is the contents of the published config file:

    ```php
    <?php

    use Appetiser\Admin\Http\Controllers\Admin\AuthController;
    use Appetiser\Admin\Http\Controllers\Admin\ProfileController;

    return [
        /*
        | Here you may overwrite the default controller used by admin. Be sure the
        | that the existing methods are still available for the default route methods
        | to work.
        */
        'controllers' => [
            'auth'    => AuthController::class,
            'profile' => ProfileController::class
        ]
    ];
    ```

- On your admin.php route file.

    ```php
    <?php

    use Appetiser\Admin\Support\Admin;

    Admin::routes();
    ```

- If you want to ommit the the existing methods but want to keep some, you can pass on array of options which by default value are true.
    ```php
    <?php

    use Appetiser\Admin\Support\Admin;

    Admin::routes([
        'logout'      => false,
        'check-email' => false,
        'me'          => true
    ]);
    ```

- Out of the box there is a middleware for authenticated admin user and can be used on you custom route.
    ```php
    <?php

    use Appetiser\Admin\Facades\Admin;

    Route::prefix('admin')
        ->middleware('auth:admin')
        ->group(...);
    ```

## Filament
Add this on the you PanelProvider.
```php
use Appetiser\Admin\Filament\Pages\AdminProfile;

return $panel
        //  ...other options
        ->profile(AdminProfile::class, false)
        ->discoverResources(
            in: base_path('modules/AdminModule/src/Filament/Resources'),
            for: 'Appetiser\\Admin\\Filament\\Resources'
        )
        ->discoverPages(
            in: base_path('modules/AdminModule/src/Filament/Pages'),
            for: 'Appetiser\\Admin\\Filament\\Pages'
        )
        //  ..other options
```

### Enabling password reset on CMS:
```php
use Appetiser\Admin\Filament\Pages\AdminProfile;

return $panel
        //  ...other options
        ->passwordReset()
        //  ..other options
```
Baseplate Core auth configuration. `config/auth.php`

```php
// auth.php

    'passwords' => [
        //...other configurations
        'admins' => [
            'provider' => 'cms_admins',
            'table' => 'admin_password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
        //...other configurations
    ],
```

## Support

If you have any concerns please feel free to share it with us! Contact us
@ [cj.cabug-os@appetiser.com.au](mailto:cj.cabug-os@appetiser.com.au)

## Roadmap

There are no planned additional features for this module yet.

## Authors and acknowledgment

Author: [CJ Ronxel Cabug-os](cj.cabug-os@appetiser.com.au)

Contributors:

- [Wilmon Agulo](mailto:wilmon.agulo@appetiser.com.au)
- 

## Licenses

Copyright 2023 Appetiser Pty Ltd

Licensed under the Apache License, Version 2.0 (the "License"); you may not use this file except in compliance with the
License. You may
obtain a copy of the License at

https://www.apache.org/licenses/LICENSE-2.0

Unless required by applicable law or agreed to in writing, software distributed under the License is distributed on an "
AS IS" BASIS,
WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the License for the specific language
governing permissions and
limitations under the License.
