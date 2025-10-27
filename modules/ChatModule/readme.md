# Appetiser Chat Module

## What?

The chat module is used for implementing ably chat for your baseplate-core laravel application.

## Prerequisites

- PHP 8.1
- baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)
- auth-module (will be auto installed by `lego`) (https://gitlab.com/appetiser/baseplate/backend/auth-module)

## Installation

1. php artisan lego:install ChatModule
2. Register the module service provider in config/concord.php
    ```php
    'modules' => [
        \Appetiser\Chat\Providers\ModuleServiceProvider::class,
    ],
    ```
3. Add `ABLY_KEY=` to your .env file.
4. Apply the following to the User model:
   ```php
   // modules/AuthModule/Models/User.php

   namespace Appetiser\Auth\Models;

   use Appetiser\Chat\Channels\HasUserAblyChannel;
   use Appetiser\Chat\ChatOccupant;
   use Appetiser\Chat\Models\Traits\HandlesOnlineStatus;
   use Appetiser\Chat\Models\Traits\ManagesChannel;
   use Illuminate\Foundation\Auth\User as Authenticatable;

   class User extends Authenticatable implements ChatOccupant, HasUserAblyChannel
   {
       use ManagesChannel;
       use HandlesOnlineStatus;
       // ...

   ```
5. Apply the `Appetiser\Chat\Http\Middleware\SyncOnlineStatus` middleware to all routes:
    ```php
    // app/Http/Kernel.php

    use Appetiser\Chat\Http\Middleware\SyncOnlineStatus;


    class Kernel extends HttpKernel
    {
    
        // ...    

        protected $middlewareGroups = [
            'web' => [
                // ...
                SyncOnlineStatus::class,
            ],

            'api' => [
                // ...
                SyncOnlineStatus::class,
            ],
        ];
   
        // ....
   ```
6. php artisan migrate

