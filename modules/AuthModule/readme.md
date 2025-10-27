# Appetiser Auth Module

## What?

This module provides authentication features to your baseplate-core application.

## Prerequisites

- PHP 8.1
- baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)
- media-module (https://gitlab.com/appetiser/baseplate/backend/media-module)

## Installation

1. Run: php artisan lego:install AuthModule
2. Register the module service provider in config/concord.php
   ```php
   'modules' => [
       \Appetiser\Auth\Providers\ModuleServiceProvider::class,
   ],
   ```
3. php artisan migrate
4. Seed the roles and permissions: `php artisan app:acl:sync`

## Configuration

Baseplate core utilizes the auth config provider users model default set to `Appetiser\Auth\Models\User::class`.

``` php
// config('auth.providers.users.model')

'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model'  => Appetiser\Auth\Models\User::class,
    ]
],
```

#### If you want to user your own user model you may want to replace
```php 
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model'  => App\Models\User::class,
    ]
],
```

and your custom model should extend the `Appetiser\Auth\Models\User`


```php
<?php

namespace App\Models;

use Appetiser\Auth\Models\User as AuthModuleUser;
...

class User extends AuthModuleUser
{

}
```

### Optional Environment Configuration

add this on your .env file
```dotenv
# ReCaptcha Secret Key
RECAPTCHA_SECRET_KEY=your_secret_key
```

- Enabling recaptcha
```php
Route::post('login', [AuthController::class, 'login'])
    ->name('login')
    ->middleware('recaptcha')
```
Recaptcha token can be set in headers as `X-Recaptcha-Token` and in payload as `recaptcha`.


Config files for the following are located in `src/resources/config`:
* Spatie Laravel Medialibrary
* Spatie Laravel Permission
* Laravel Sanctum

## Filament
Add this on the you PanelProvider.
```php
return $panel
        // other options
        ->discoverResources(
            in: base_path('modules/AuthModule/src/Filament/Resources'),
            for: 'Appetiser\\Auth\\Filament\\Resources'
        )
        ->discoverPages(
            in: base_path('modules/AuthModule/src/Filament/Pages'),
            for: 'Appetiser\\Auth\\Filament\\Pages'
        )
        // other options
```

## Contribution

* Anthony Alaan (anthony.alaan@appetiser.com.au) - Author / Maintainer
* Wilmon Agulo (wilmon.agulo@appetiser.com.au)
* Bryan Mulingbayan (bryan.mulingbayan@appetiser.com.au)

If you'd like to report bugs or add improvements, feel free to create a new Issue or Merge Request and we'll start a
discussion
