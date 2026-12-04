<p align="center"><a href="https://gala.agepac.org" target="_blank"><img src="https://github.com/agepac-org/gala.agepac.org/blob/main/public/icon-512.png?raw=true" height="200" alt="AGEPAC 30 year anniversary logo"></a></p>

# Le Bal des Pilotes - AGEPAC Gala

<p align="center">
<a href="https://github.com/agepac-org/gala.agepac.org/actions/workflows/deploy.yml"><img src="https://github.com/agepac-org/gala.agepac.org/actions/workflows/deploy.yml/badge.svg" alt="Deploy"></a>
</p>

The official landing page for the AGEPAC (Association Générale des Étudiants Pilotes de l'Aviation Civile) Gala event, deployed at [gala.agepac.org](https://gala.agepac.org).

## About

This project is a Laravel-based static site that showcases the annual AGEPAC Gala event "Le Bal des Pilotes" (The Pilots' Ball). The site is built using modern web technologies and deployed as a static site to Cloudflare Workers for optimal performance and global distribution.

## Stack

A Laravel 13 app used only to render Blade views, exported to static HTML with [spatie/laravel-export](https://github.com/spatie/laravel-export) and served as static assets by Cloudflare Workers. Styling is Tailwind CSS, interactivity is Alpine.js, both built with Vite.

- `resources/views/` — the page (`welcome.blade.php`) and its Blade components
- `resources/css/`, `resources/js/` — Tailwind theme and Alpine
- `public/` — images and icons, copied as-is
- `routes/web.php` — the page's title, description and social preview tags, via [Laravel Head](https://laravel.com/docs/head)
- `config/services.php` — the Mailcoach list key and Cloudflare Analytics token, read from `MAILCOACH_LIST_KEY` and `CLOUDFLARE_ANALYTICS_TOKEN`

Nothing runs server-side in production: the newsletter form posts directly to Mailcoach. The route skips the `web` middleware group, so no database, sessions or `APP_KEY` are needed.

## Development

Requires PHP 8.3+, Composer and Node.js 22.12+. With [Herd](https://herd.laravel.com), the site is served at `http://gala.agepac.org.test`.

```bash
composer install
npm ci
cp .env.example .env
npm run dev
```

Code style (PHP and Blade) is [Pint](https://laravel.com/docs/pint), configured in `pint.json`; Blade formatting uses the prettier packages in `package.json`. Run `composer lint` to fix and `composer test:lint` to check.

## Deployment

Every push to `main` runs `php artisan export` (which builds the assets with Vite, then renders the page to `dist/`) and deploys `dist/` to Cloudflare via GitHub Actions (`.github/workflows/deploy.yml`), recording it as a deployment to the `production` environment on GitHub. Pull requests only check code style and build (`.github/workflows/ci.yml`). Both share `.github/workflows/build.yml`.

The workflow needs the `CLOUDFLARE_API_TOKEN` and `CLOUDFLARE_ACCOUNT_ID` repository secrets. It also reads the `MAILCOACH_LIST_KEY` (required) and `CLOUDFLARE_ANALYTICS_TOKEN` (optional) repository variables, plus `APP_URL` to override `https://gala.agepac.org`. They're variables rather than secrets because they end up in the public page.

To export locally, stop `npm run dev` first: while it runs, the page points at the Vite dev server.

## Maintenance

Dependabot opens one grouped PR per month each for Composer, npm and GitHub Actions, plus security PRs as advisories are published. If CI is green, merging deploys it.

## Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature-name`
3. Make your changes
4. Check the code style: `composer test:lint` (or fix it with `composer lint`)
5. Commit your changes: `git commit -m 'Add feature'`
6. Push to the branch: `git push origin feature-name`
7. Submit a pull request

CI checks the code style and that the site exports on every pull request.

## License

This project is licensed under the MIT License. See the `composer.json` file for details.

---

Built with ❤️ for the AGEPAC community
