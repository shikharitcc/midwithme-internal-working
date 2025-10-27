# Appetiser Notification Module

## What?

The notification module is used for implementing notification feature for your baseplate-core laravel application.

## Prerequisites

- baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)
- auth-module (https://gitlab.com/appetiser/baseplate/backend/auth-module)

## Installation

1. php artisan lego:install NotificationModule
2. Register the module service provider in config/concord.php
   ```php
   'modules' => [
       \Appetiser\Notification\Providers\ModuleServiceProvider::class,
   ],
   ```
3. php artisan migrate

## Support

If you have any concerns please feel free to share it with us! Contact us
@ [mark.almadin@appetiser.com.au](mailto:mark.almadin@appetiser.com.au)

## Roadmap

There are no planned additional features for this module yet.

## Authors and acknowledgment

Author: [Mark Kevin Almadin](mailto:mark.almadin@appetiser.com.au)

Contributors:

- [Wilmon Agulo](mailto:wilmon.agulo@appetiser.com.au)
- [Anthony Alaan](mailto:anthony.alaan@appetiser.com.au)

## Licenses

Copyright 2022 Appetiser Pty Ltd

Licensed under the Apache License, Version 2.0 (the "License"); you may not use this file except in compliance with the License. You may
obtain a copy of the License at

https://www.apache.org/licenses/LICENSE-2.0

Unless required by applicable law or agreed to in writing, software distributed under the License is distributed on an "AS IS" BASIS,
WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the License for the specific language governing permissions and
limitations under the License.
