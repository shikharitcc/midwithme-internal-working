# SMS Module

## What?

The SMS module is used for implementing SMS notifications for your baseplate-core laravel application.

## Prerequisites

* baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)

## Installation

1. php artisan lego:install SmsModule
2. Register the module service provider in config/concord.php
    ```php
    'modules' => [
        \Appetiser\Sms\Providers\ModuleServiceProvider::class,
    ],
    ```
3. Change the default SMS driver to the preferred one in .env
    ```dotenv
    SMS_DRIVER=twilio
    ```
   Available drivers are: twilio, sns, log

## Usage

### ENV Variables

#### Twilio Driver

```dotenv
TWILIO_AUTH_TOKEN=
TWILIO_ACCOUNT_SID=
TWILIO_FROM=
```

#### AWS SNS Driver

```dotenv
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=
AWS_SNS_FROM=
```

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

