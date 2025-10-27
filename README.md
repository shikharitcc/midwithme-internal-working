# Appetiser Baseplate Core

Boilerplate for Backend API with installable modules. It's a minimal package that consists of the latest [Laravel](https://laravel.com/) version, with the following packages preinstalled: [Concord Modules](https://konekt.dev/concord/1.x/README), [Composer Merge Plugin](https://github.com/wikimedia/composer-merge-plugin), and our module management tool `lego` artisan command.

## Modules

Modules are features/functionality that can be installed using the `lego` artisan command, and they are built as [Concord In-app Modules](https://konekt.dev/concord/1.x/modules), and we're recommending backend devs to get familiarized with how it works with a quick read [here](https://konekt.dev/concord/1.x/README).

## Getting Started

These instructions will get you a copy of the project up and running on your local machine for development and testing purposes.

## Prerequisites

-   Composer 2.3
-   PHP 8.2
    -   BCMath PHP Extension
    -   Ctype PHP Extension
    -   JSON PHP Extension
    -   Mbstring PHP Extension
    -   OpenSSL PHP Extension
    -   PDO PHP Extension
    -   SQLite 3 PHP Extension
    -   Tokenizer PHP Extension
    -   XML PHP Extension
    -   Exif PHP Extension

### Installing Baseplate Core

#### Warning: Make sure you have PHP 8.2 installed on your machine before proceeding because you will pull the older version of the baseplate-core if you have PHP 8.1 or lower.

#### Setup Composer for New Project Creation

##### Step 1: Create Personal Access Token in GitLab

-   Log in to your GitLab account.
-   Click on your profile picture and select "Settings" from the dropdown menu.
-   On the left-hand side, click on "Access Tokens" under the section "User Settings".
-   Enter a name for the token under the "Name" field and an optional expiry date if you want the token to not last forever.
-   Choose the desired scopes. For working with the GitLab API, you will at least need the 'api' scope.
-   Click on the "Create personal access token" button when you're done.
-   GitLab will now display the personal access token. Make sure to copy this now as you will not be able to retrieve the access token later.

##### Step 2: Create an `auth.json` file in your root composer directory

-   Open a terminal/cmd prompt.
-   Navigate to your root composer directory by running command cd `<composer_root_directory>`. Replace `<composer_root_directory>` with your actual directory path.
    -   For MacOS user `composer_root_directory` is `~/.composer`
    -   For Ubuntu/Linux `composer_root_directory` is `~/.config/composer`
-   Create a new empty file named auth.json by running the command touch auth.json.
-   Open the file in your preferred text editor by running command `nano auth.json` or `vi auth.json`.

##### Step 3: Create an `auth.json` file in your root composer directory

-   Add the following content to auth.json, replacing 'token_id' with the token you just created:

    ````sh
    {
        "bitbucket-oauth": {},
        "github-oauth": {},
        "gitlab-oauth": {},
        "gitlab-token": {
            "gitlab.com":"<token_id>"
        },
        "http-basic": {},
        "bearer": {}
    }```

    ````

-   Replace `<token_id>` in the `{"gitlab.com":"<token_id>"}` with the personal access token from GitLab that you copied earlier.
-   Save and close the file. If you're using nano, you can do this by pressing `CTRL+X`, then `Y` to confirm, and finally `Enter`. If you're using vi, press `ESC`, then `:`, type `wq`, and hit `Enter`.

The auth.json file with your GitLab token should now be in your root composer folder, allowing you to authenticate with GitLab via composer.

After satisfying the prerequisites above, let's assume you're installing this as a new project called `my-new-project`.

-   Open a terminal/command prompt window and execute (please modify `my-new-project` to your correct project name)
    ```sh
    composer create-project appetiser/baseplate-core my-new-project --repository="{\"type\":\"vcs\",\"url\":\"https://gitlab.com/appetiser/baseplate/backend/baseplate-core\"}" --stability=dev
    ```
-   Update .env based on your local configuration
-   List or install modules using `lego` command

## Commands

-   `php artisan lego:list-modules` - View the list of installable modules using the lego command
-   `php artisan lego:install module_name` - Install a selected module. Please read the module's readme file for post install requirements.
-   `php artisan lego:create module_name` - Create new module. Please read the module's readme file for post install requirements.

## Filament Admin

Baseplate core already has support for Admin CMS using [Filament PHP](https://filamentphp.com/).

Initialize filament using `php artisan initiate-cms`.

This will create a `Providers/Filament/AdminPanelProvider.php` inside Providers folder.

Each modules that has a filament resource, pages etc. provides documention on how to register them in the `AdminPanelProvider.php`

#### List of modules that has support for Filament admin.

| Modules                                                                                   | Description                                                |
| ----------------------------------------------------------------------------------------- | ---------------------------------------------------------- |
| [Auth Module](https://gitlab.com/appetiser/baseplate/backend/auth-module)                 | User list (Edit and Delete user)                           |
| [Admin Module](https://gitlab.com/appetiser/baseplate/backend/admin-module)               | Updating Admin Profile (Name, email and updating password) |
| [App Settings Module](https://gitlab.com/appetiser/baseplate/backend/app-settings-module) | Privacy Policy, Terms and Condition and App Versioning.    |
| [FAQ Module](https://gitlab.com/appetiser/baseplate/backend/faq-module)                   | FAQ List                                                   |
| [Reporting Module](https://gitlab.com/appetiser/baseplate/backend/reporting-module)       | Report and Issue tracker.                                  |

#### Parking filament CMS on a subdomain

```
APP_URL=http://localhost
APP_CMS_URL=http://cms.localhost
```

```php
return $panel
    ...
    ->domain(config('app.cms_url'))
    // ->path() - should be removed.
    ...
```

Panel configuration is not limited to one-line configuration.

Example:

```php
return $panel
    ...
    ->when($isLocal, function (Panel $panel) {
        $panel->domain(config('app.url'));
        $panel->path('admin');
    }, function (Panel $panel) {
        $panel->domain(config('app.cms_url'));
    })
    ...
```

#### Additional S3 Bucket Cross-origin resource sharing (CORS) configuration:

```php
[
    {
        "AllowedHeaders": [
            "*"
        ],
        "AllowedMethods": [
            "HEAD",
            "GET",
            "PUT",
            "POST",
            "DELETE"
        ],
        "AllowedOrigins": [
            "*"
        ],
        "ExposeHeaders": [
            "Access-Control-Allow-Origin"
        ],
        "MaxAgeSeconds": 3000
    }
]
```

## Serving

You can serve the application on LAMP/XAMPP/LEMP stack or use its builtin server `php artisan serve`

## Coding Standards

We're using PSR2 for coding standards, configuration can be found in `phpcs.xml`

-   To check if your code follow the standard, run this on your terminal `vendor/bin/phpcs`

## CI/CD

We haven't finalized this section yet. Please check again next time.

## Libraries

-   [https://konekt.dev/concord/1.x/overview](https://konekt.dev/concord/1.x/overview)
-   [https://github.com/BenSampo/laravel-enum](https://github.com/BenSampo/laravel-enum)

## Appetiser Tools & Components

-   [AWS SES logger](https://gitlab.com/appetiser/tools/aws-ses-logger)

## Contributing

If you found any bugs, issues, typos or you want to add some changes, [merge request](https://docs.gitlab.com/ee/gitlab-basics/add-merge-request.html) is very much appreciated. Thanks!

-   Anthony Alaan (anthony.alaan@appetiser.com.au) - Author / Maintainer
-   Wilmon Agulo (wilmon.agulo@appetiser.com.au)

## Utils

Tinkering to create admin

```php
# For local only

use Appetiser\Admin\Models\Admin;

Admin::create([
    'name' => 'MidwithMe Admin',
    'email' => 'admin@midwithme.com.au',
    'password' => Hash::make('W7Z6^bHe5Tkx')
]);
```
