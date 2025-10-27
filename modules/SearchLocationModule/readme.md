# Appetiser Search Location Module

## What?

This module provides Google Places features to your baseplate-core application.

## Prerequisites

* baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)

## Installation

1. Run: php artisan lego:install SearchLocationModule
2. Register the module service provider in config/concord.php
    ```php
    'modules' => [
        \Appetiser\SearchLocation\Providers\ModuleServiceProvider::class,
    ],
    ```
3. Add the following to the .env file:
   ```dotenv
   PLACES_API_KEY=
   PLACES_RESTRICT_COUNTRY=au #leave this empty if you want to see place results from all over the world
   ```

## Contribution

* Anthony Alaan (anthony.alaan@appetiser.com.au) - Author / Maintainer
* Wilmon Agulo (wilmon.agulo@appetiser.com.au)

If you'd like to report bugs or add improvements, feel free to create a new Issue or Merge Request and we'll start a
discussion :)
