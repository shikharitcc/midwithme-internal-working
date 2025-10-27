# Appetiser App Settings Module

## What?

This module provides the App Version and Settings features to your baseplate-core application.

## Prerequisites

- PHP 8.1
- baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)
- auth-module (https://gitlab.com/appetiser/baseplate/backend/auth-module)

## Installation

1. Run: php artisan lego:install AppSettingsModule
2. Register the module service provider in config/concord.php
   ```php
   'modules' => [
       \Appetiser\AppSettings\Providers\ModuleServiceProvider::class,
   ],
   ```
3. php artisan migrate

## Filament
Add this on the you PanelProvider.
```php
return $panel
        // other options
        ->discoverResources(
            in: base_path('modules/AppSettingsModule/src/Filament/Resources'),
            for: 'Appetiser\\AppSettings\\Filament\\Resources'
        )
        ->discoverPages(
            in: base_path('modules/AppSettingsModule/src/Filament/Pages'),
            for: 'Appetiser\\AppSettings\\Filament\\Pages'
        )
        // other options
```

## Support
If you have any concerns please feel free to share it with us! Contact us
@ [jastine.tanjuaquio@appetiser.com.au](mailto:jastine.tanjuaquio@appetiser.com.au)

Contributors:
- [Wilmon Agulo](mailto:wilmon.agulo@appetiser.com.au)
- [Anthony Alaan](mailto:anthony.alaan@appetiser.com.au)
- [Bryan Mulingbayan](mailto:bryan.mulingbayan@appetiser.com.au)


## Licenses

Copyright 2022 Appetiser Pty Ltd

Licensed under the Apache License, Version 2.0 (the "License"); you may not use this file except in compliance with the License. You may
obtain a copy of the License at

https://www.apache.org/licenses/LICENSE-2.0

Unless required by applicable law or agreed to in writing, software distributed under the License is distributed on an "AS IS" BASIS,
WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the License for the specific language governing permissions and
limitations under the License.

