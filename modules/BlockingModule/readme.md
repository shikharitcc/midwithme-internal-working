# Blocking Module

## What?

The reporting module is used for implementing blocking feature for your baseplate-core laravel application.

## Prerequisites

* baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)
* auth-module (will be auto installed by `lego`) (https://gitlab.com/appetiser/baseplate/backend/auth-module)

## Installation

1. Run the following command: `php artisan lego:install BlockingModule`
2. Register the module service provider in config/concord.php
    ```php
    'modules' => [
        \Appetiser\Blocking\Providers\ModuleServiceProvider::class,
    ],
    ```
3. Run the following command: `php artisan migrate`
4. Add the `Blockable` interface and `CanBeBlocked` trait to the model to allow users to block the model:
    ```php
    use Appetiser\Job\Models\Job;
    use Appetiser\Blocking\Models\Interfaces\Blockable;
    use Appetiser\Blocking\Models\Traits\CanBeBlocked;
    
    class Job extends \Illuminate\Database\Eloquent\Model implements Blockable
    {
        use CanBeBlocked;
    }
    ```

## Usage

To filter out results that are blocked by the current user, use the `whereNotBlockedForCurrentUser` scope on
a `Blockable` model

```php
use \Appetiser\Job\Models\Job;

$jobs = Job::whereNotBlockedForCurrentUser()->get();
```

Ideally, you would want to use this scope in your controller to filter out blocked results before returning them to the
user.

## Support

If you have any concerns please feel free to share it with us! Contact us
@ [anthony.alaan@appetiser.com.au](mailto:anthony.alaan@appetiser.com.au)

## Roadmap

There are no planned additional features for this module yet.

## Authors and acknowledgment

Author: [Anthony Alaan](mailto:anthony.alaan@appetiser.com.au)

Contributors:

- [Wilmon Agulo](mailto:wilmon.agulo@appetiser.com.au)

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

