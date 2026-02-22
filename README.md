# Laravel Project Management SaaS Backend API

## Overview
This project is a multi-tenant SaaS backend API for project management, built with Laravel 12. It implements API versioning and follows the MVSC (Model-View-Service-Controller) repository architecture for clean code separation and scalability.

## Features
- Multi-tenancy support
- API versioning (e.g., /api/v1/)
- MVSC repository architecture
- Policies for authorization (planned)
- Pest for feature and unit testing (planned)

## Folder Structure
```
app/
  Http/
    Controllers/         # API controllers
    Requests/            # Form request validation
  Models/                # Eloquent models
    User.php
    Tenant/
  Providers/             # Service providers
    AppServiceProvider.php
  Repositories/          # Repository pattern
    Contracts/
    Eloquent/
  Services/
    Core/
bootstrap/               # Laravel bootstrap files
config/                   # Application configuration
  app.php
  auth.php
  ...
database/
  factories/             # Model factories
  migrations/            # Database migrations
  seeders/               # Database seeders
public/                   # Public entry point
resources/
  css/
  js/
  views/
routes/
  api.php                # API routes
  console.php            # Console routes
storage/                  # Storage (logs, cache, etc.)
tests/
  Feature/               # Pest feature tests
  Unit/                  # Pest unit tests
vendor/                   # Composer dependencies
```

## Planned Technologies
- **Policies**: For fine-grained authorization and access control.
- **Pest**: For feature and unit testing.

## Getting Started
1. Clone the repository
2. Run `composer install`
3. Configure your `.env` file
4. Run migrations: `php artisan migrate`
5. Start development server: `php artisan serve`

## API Versioning
All API endpoints are versioned (e.g., `/api/v1/`).

## Testing
Feature and unit tests are located in the `tests/Feature` and `tests/Unit` directories. Pest is used as the testing framework.

## License
MIT
