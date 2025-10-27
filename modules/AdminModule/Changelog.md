# Changelog

All notable changes to this module will be documented in this file.

## [v0.0.3] - 2024-04-29
# Added
- Gitlab templates (issue and feature requests).

# Fixed
- Admin Profile changing password (follow filament form workflow) https://gitlab.com/appetiser/baseplate/backend/admin-module/-/commit/c3cf772d5f0c960749fa051b94f88f82a03beaa8

## [v0.0.2] - 2024-04-13
### Added
- Skip test warning if `Admin::route()` is not used/registered https://gitlab.com/appetiser/baseplate/backend/admin-module/-/commit/3cc22741eb7cdad1ec2cfb545de4400483186a15
- Test case helper function https://gitlab.com/appetiser/baseplate/backend/admin-module/-/commit/7cdf6aef6c0119b9b6f3984d521cb8ad14085662
- Update README.md https://gitlab.com/appetiser/baseplate/backend/admin-module/-/commit/bc3ede59914d9edc6f4c4d2206795d8bfd59575f

## [v0.0.1] - 2024-03-28
### Added
- Admin Authentication
- Admin CMS Filament files
- Artisan command to create new admin `php artisan admin:new {email} {password}`
