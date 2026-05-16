# Talent Board - Advanced WordPress Job Portal

![WordPress](https://img.shields.io/badge/WordPress-6.x-blue)
![PHP](https://img.shields.io/badge/PHP-8.x-purple)
![Docker](https://img.shields.io/badge/Docker-ready-blue)
![PHPCS](https://img.shields.io/badge/Code%20Style-WordPress%20Coding%20Standards-green)

Talent Board is a production-style WordPress job platform built for a developer portfolio. It uses a custom theme for the user interface and a custom plugin for the application data model, roles, secure forms, dashboards, AJAX workflows, REST endpoints, and demo content.

## Live Demo

- Job board: https://tb.xo.je/wp/jobs/
- Repository: https://github.com/tharun-2612/talent-board
- Portfolio: https://tharun-2612.github.io

## What This Project Demonstrates

- Building a WordPress feature as a real product instead of a page-builder demo
- Keeping custom post types and domain data inside a plugin so data survives theme changes
- Creating secure frontend workflows with nonces, sanitization, escaping, rate limiting, and role checks
- Designing separate candidate and employer journeys with dashboards and job management
- Preparing a project for local development, live hosting, and GitHub review

## Highlights

- Custom WordPress theme: `talentboard`
- Custom core plugin: `talentboard-core`
- Jobs, Companies, and Applications custom post types
- Job Categories and Job Locations taxonomies
- Employer and Candidate roles
- Custom login, registration, and password reset pages
- Role-based redirects after login/register
- Seeded demo companies, jobs, and applications
- Candidate saved jobs/favorites with AJAX and user meta
- Employer dashboard for editing, closing, deleting jobs, and viewing applicants
- Application status workflow: Pending, Reviewed, Shortlisted, Rejected
- Advanced AJAX search with keyword, salary, work mode, experience, category, and location filters
- Frontend job submission and application forms
- Email notifications using `wp_mail()` templates
- Security hardening with nonces, sanitization, escaping, ownership checks, rate limiting, and honeypot fields
- REST API endpoints for jobs and applications

## Tech Stack

- WordPress 6.x
- PHP 8.x
- MySQL
- Docker Compose or XAMPP
- WordPress hooks, WP_Query, REST API, AJAX
- Composer, PHPCS, WordPress Coding Standards
- npm and Prettier

## Project Structure

```text
app/public/wp-content/
|-- plugins/
|   `-- talentboard-core/
`-- themes/
    `-- talentboard/
docs/
screenshots/
scripts/
video-demo/
```

## Quick Start

```bash
composer install
npm install
docker compose up
```

Or run the setup script on Windows:

```powershell
./scripts/install.ps1
```

For macOS/Linux:

```bash
bash scripts/install.sh
```

Open WordPress:

```text
http://localhost:8080
```

Optional phpMyAdmin profile:

```bash
docker compose --profile tools up
```

phpMyAdmin then runs at:

```text
http://localhost:8081
```

## XAMPP Setup

If Docker Desktop is not available, use XAMPP:

1. Start Apache and MySQL in XAMPP.
2. Create a database named `talentboard` in phpMyAdmin.
3. Install WordPress at `C:\xampp\htdocs\talentboard`.
4. Copy `app/public/wp-content/themes/talentboard` into WordPress `wp-content/themes/`.
5. Copy `app/public/wp-content/plugins/talentboard-core` into WordPress `wp-content/plugins/`.
6. Open `http://localhost/talentboard`.

Database defaults for XAMPP:

```text
Database name: talentboard
Username: root
Password: leave empty
Database host: localhost
```

## WordPress Setup

Create these pages and assign their matching templates:

- `Login` using `Login`
- `Register` using `Register`
- `Password Reset` using `Password Reset`
- `Dashboard` using `Dashboard`
- `Submit Job` using `Submit Job`
- `Edit Job` using `Edit Job`

Jobs archive:

```text
/jobs/
```

## Deployment Checklist

- Activate the `Talent Board` theme
- Activate the `Talent Board Core` plugin
- Confirm demo data seeding has run
- Set permalinks to `Post name`
- Create auth/dashboard pages
- Assign page templates
- Create a primary navigation menu
- Test employer registration and dashboard redirects
- Test candidate registration and saved jobs
- Test frontend job application emails

## Code Quality

Install dependencies:

```bash
composer install
npm install
```

Run checks:

```bash
composer run lint:php
npm run format:check
```

Auto-fix:

```bash
composer run fix:php
npm run format
```

Configuration files:

- `.editorconfig`
- `composer.json`
- `package.json`
- `phpcs.xml`
- `.gitignore`

## REST API Examples

```text
GET /wp-json/talentboard/v1/jobs?search=wordpress
```

```bash
curl -X POST http://localhost:8080/wp-json/talentboard/v1/applications \
  -d "job_id=1" \
  -d "name=Demo Candidate" \
  -d "email=candidate@example.com" \
  -d "message=I am interested in this role."
```

## Screenshots And Video

The live demo is the main review target. The `screenshots/` and `video-demo/` folders are reserved for portfolio assets such as homepage, job archive, single job, dashboard, login/register, and short walkthrough captures.

## Documentation

- `docs/architecture.md`
- `docs/code-quality.md`
- `docs/deployment-checklist.md`

## Roadmap

- Resume uploads with file validation
- Stripe or WooCommerce featured job payments
- React employer dashboard
- PDF resume/application export
- Notification center
- Headless frontend option

## Portfolio Notes

This project follows a common WordPress best practice: custom post types and domain data live inside a plugin so jobs, companies, and applications remain available if the theme changes.