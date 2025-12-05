# Overview

This is a Laravel 12 "Donate to Unlock" platform with PayPal and Midtrans payment gateway integration. Users can donate to unlock premium content. The application supports dark/light mode, demo mode for testing, automatic currency conversion (Midtrans requires IDR), and secure credential masking. Ready for cPanel deployment.

## Recent Changes (December 2025)

- Fixed PayPal/Midtrans services null pointer errors with proper nullable handling
- Implemented dark/light mode toggle on public pages with localStorage persistence
- Created demo mode system (DEMO_MODE env) to block dashboard CRUD while allowing webhooks
- Added credential masking to hide payment secrets in settings UI
- Built CurrencyService for auto-conversion (USD/EUR/GBP to IDR) with minimum amount validation
- Added exchange rate settings UI in dashboard
- Created .htaccess files for cPanel deployment

# User Preferences

Preferred communication style: Simple, everyday language.

# System Architecture

## Web Framework
- **Laravel 12**: The application uses Laravel framework as its core, providing routing, dependency injection, ORM (Eloquent), migrations, queue processing, and real-time event broadcasting capabilities
- **PHP 8.2+**: Leverages modern PHP features including type hints and strict typing
- **MVC Pattern**: Follows Laravel's Model-View-Controller architecture for separation of concerns

## Frontend Architecture
- **Vite**: Modern build tool replacing Laravel Mix, configured to process CSS and JavaScript assets with hot module replacement support
- **TailwindCSS 4**: Utility-first CSS framework using the latest @tailwindcss/vite plugin for styling
- **Blade Templates**: Laravel's templating engine for server-side rendering of views
- **Axios**: HTTP client for AJAX requests, preconfigured with CSRF token handling

## Development Workflow
- **Concurrently**: Runs multiple development processes simultaneously (server, queue, logs, and Vite)
- **Laravel Pail**: Real-time log viewing from the command line
- **Laravel Sail**: Docker-based local development environment (optional)
- **Laravel Pint**: Opinionated PHP code formatter for consistent code style

## Authentication & Authorization
- **Custom Admin Authentication**: Implements AdminAuth middleware for protecting dashboard routes
- **Session-based Authentication**: Uses Laravel's session management with cookie encryption
- **CSRF Protection**: Built-in protection via VerifyCsrfToken middleware

## Error Handling
- **Whoops**: Pretty error pages during development for better debugging experience
- **Laravel Exception Handler**: Centralized exception handling with custom error views

## Testing Infrastructure
- **PHPUnit**: Primary testing framework included in dev dependencies
- **Faker**: Generate fake data for database seeding and testing
- **Mockery**: Mocking library for unit tests

## Development Tools
- **Laravel Tinker**: REPL for interacting with the application
- **Laravel Pint**: Code style fixer following Laravel conventions
- **Composer Scripts**: Automated setup, development, and testing workflows

# External Dependencies

## Payment Processing
- **PayPal API**: Integrated via PaypalService for handling donations
  - Requires PAYPAL_CLIENT_ID configuration
  - Requires PAYPAL_SECRET configuration
  - Error handling indicates strict type requirements (non-nullable strings)

## HTTP Client
- **Guzzle 7**: HTTP client library for making API requests to external services
- **PSR-7/PSR-18**: Standard HTTP message interfaces for interoperability

## Third-Party Libraries
- **Monolog**: Logging library for application and error logging
- **Carbon**: Date/time manipulation library with comprehensive timezone support
- **Ramsey UUID**: UUID generation for unique identifiers
- **Symfony Components**: Various Symfony packages for console, HTTP foundation, error handling, and finder utilities

## CORS Support
- **Fruitcake CORS**: Handles Cross-Origin Resource Sharing for API endpoints

## Data Validation
- **Egulias Email Validator**: RFC-compliant email validation

## Asset Management
- **npm/Node.js**: Frontend package management
- **Concurrently**: Run multiple npm scripts simultaneously during development

## File Storage
- **League Flysystem**: Abstraction layer for filesystem operations supporting local and cloud storage

## Queue System
- **Laravel Queue**: Background job processing with configurable drivers (database, Redis, etc.)
- **Cron Expression Parser**: Schedule recurring tasks using cron syntax