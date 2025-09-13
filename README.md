<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/clarkewing/gala.agepac.org/refs/heads/master/public/icon-512.png" width="400" alt="AGEPAC 30 year anniversary logo"></a></p>

# Le Bal des Pilotes - AGEPAC Gala

<p align="center">
<a href="https://github.com/clarkewing/gala.agepac.org/actions/workflows/tests.yml"><img src="https://github.com/clarkewing/gala.agepac.org/actions/workflows/tests.yml/badge.svg" alt="Tests"></a>
<a href="https://github.com/clarkewing/gala.agepac.org/actions/workflows/code-quality.yml"><img src="https://github.com/clarkewing/gala.agepac.org/actions/workflows/code-quality.yml/badge.svg" alt="Code Quality"></a>
</p>


The official landing page for the AGEPAC (Association Générale des Étudiants Pilotes de l'Aviation Civile) Gala event, deployed at [gala.agepac.org](https://gala.agepac.org).

## About

This project is a Laravel-based static site that showcases the annual AGEPAC Gala event "Le Bal des Pilotes" (The Pilots' Ball). The site is built using modern web technologies and deployed as a static site to Cloudflare Workers for optimal performance and global distribution.

## Tech Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: TailwindCSS 4, AlpineJS 3, Vite 7
- **Testing**: Pest 4, Playwright
- **Deployment**: Cloudflare Workers
- **CI/CD**: GitHub Actions

## Prerequisites

- PHP 8.2 or higher
- Node.js 22 or higher
- Composer 2
- npm or yarn

## Installation

1. Clone the repository:
```bash
git clone https://github.com/clarkewing/gala.agepac.org.git
cd gala.agepac.org
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install Node.js dependencies:
```bash
npm ci
```

4. Set up environment configuration:
```bash
cp .env.example .env
php artisan key:generate
```

## Development

### Quick Start

The project includes a convenient development script that runs all necessary services:

```bash
composer dev
```

This command starts:
- Laravel development server
- Queue worker
- Log monitoring (Pail)
- Vite development server with hot reloading

### Manual Development Setup

Alternatively, you can run services individually:

```bash
# Start Laravel development server
php artisan serve

# In another terminal, start Vite for asset compilation
npm run dev
```

### Building Assets

To build assets for production:

```bash
npm run build
```

### Static Site Export

This project uses `spatie/laravel-export` to generate a static version of the site:

```bash
php artisan export
```

The static files will be generated in the `dist/` directory.

## Testing

### Run All Tests

```bash
composer test
```

This runs both linting and unit tests.

### Individual Test Commands

```bash
# Lint code with Laravel Pint
composer lint

# Run unit tests with Pest
composer test:unit

# Install Playwright browsers (for browser tests)
npx playwright install --with-deps
```

## Deployment

The project uses GitHub Actions for automated deployment:

1. **Tests**: Automatically run on every push and pull request
2. **Deployment**: Automatically deploys to Cloudflare Workers when tests pass on the `master` branch

### Manual Deployment

If you need to deploy manually:

1. Build the project:
```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

2. Export the static site:
```bash
php artisan export
```

3. Deploy to Cloudflare Workers:
```bash
npx wrangler deploy
```

### Environment Variables

For production deployment, the following environment variables are automatically configured:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` (defaults to https://gala.agepac.org)
- `APP_NAME` (defaults to "Le Bal des Pilotes")
- `MAILCOACH_LIST_KEY`
- `CLOUDFLARE_ANALYTICS_TOKEN` (optional)

## Project Structure

- `app/` - Laravel application code
- `resources/views/` - Blade templates
- `resources/css/` & `resources/js/` - Frontend assets
- `tests/` - Test files (Pest/PHPUnit)
- `public/` - Public assets
- `dist/` - Generated static site (after export)
- `.github/workflows/` - GitHub Actions CI/CD

## Scripts

The project includes several useful Composer scripts:

- `composer dev` - Start all development services
- `composer test` - Run all tests (lint and unit)
- `composer lint` - Run code linting
- `composer test:lint` - Test code style without fixing
- `composer test:unit` - Run unit tests only

## Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature-name`
3. Make your changes and add tests
4. Run the test suite: `composer test`
5. Commit your changes: `git commit -m 'Add feature'`
6. Push to the branch: `git push origin feature-name`
7. Submit a pull request

Please ensure your code follows the project's coding standards by running `composer lint` before submitting.

## License

This project is licensed under the MIT License. See the `composer.json` file for details.

---

Built with ❤️ for the AGEPAC community
