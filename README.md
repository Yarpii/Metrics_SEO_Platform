# Metrics SEO Platform

> **Full-featured SEO Automation Platform** built with Slim 4 + Laravel Eloquent. Includes 23 SEO tool categories, AI tools, project management, subscriptions, and admin panel.

[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-8892BF?logo=php&logoColor=white)](https://php.net)
[![Slim Framework](https://img.shields.io/badge/Slim-4.x-881155?logo=slim&logoColor=white)](https://www.slimframework.com/)
[![Laravel Eloquent](https://img.shields.io/badge/Eloquent-10.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/docs/eloquent)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?logo=docker&logoColor=white)](docker-compose.yml)

## Features

### SEO Tools (23 Categories)
- **On-Page** - Meta analyzer, content optimization
- **Technical** - Crawl management, site health
- **Keywords** - Research, tracking, clustering
- **Links** - Backlink analysis, link building
- **Content** - Strategy, gap analysis
- **Local SEO** - GMB, citations, reviews
- **Schema** - Markup generator, validator
- **Analytics** - GA4, Search Console integration
- **Automation** - Scheduled tasks, triggers
- **AI-Powered** - Content generation, optimization
- **And 13 more...**

### Core Platform
- **Authentication** - Login, register, 2FA, password reset, email verification
- **Project Management** - CRUD, archive, pause, complete workflows
- **Subscriptions** - Plans, billing, invoices, upgrade/downgrade
- **Admin Panel** - Users, roles, permissions, analytics, logs, dev tools
- **AI Tools** - Content generation, chat, templates
- **Geo Tools** - IP lookup, batch processing
- **API** - RESTful endpoints for integrations

## Quick Start

```bash
# 1. Clone
git clone https://github.com/yourusername/metrics-seo-platform.git
cd metrics-seo-platform

# 2. Configure environment
cp .env.example .env
# Edit .env with your database and mail credentials

# 3. Start with Docker (recommended)
./start.sh

# Or manual:
composer install
php -S localhost:8000 -t public
```

## Access Points

| Service | URL |
|---------|-----|
| Website | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |
| Database | localhost:3306 (user: `metrics`, pass: `metrics`) |

## Environment Variables

```env
APP_NAME="SEO Platform"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080
APP_KEY=base64:your-generated-key

DB_DRIVER=mysql
DB_HOST=db
DB_NAME=metrics
DB_USER=metrics
DB_PASS=metrics

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=465
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=ssl
```

Generate APP_KEY: `php bin/generate-key.php`

## Project Structure

```
metrics-seo-platform/
├── app/
│   ├── Controllers/        # 15+ controllers
│   ├── Models/             # 10+ Eloquent models
│   ├── Middleware/         # Auth, Permission, Role, Guest
│   ├── Core/               # View, Session, Mailer, Helpers
│   ├── Helpers/            # AuthHelper
│   ├── Handlers/           # HttpErrorHandler
│   └── Views/              # 40+ Blade-like PHP views
├── config/
│   └── routes.php          # All routes (393 lines)
├── database/
│   └── migrations/         # SQL migrations
├── public/                 # Web root
├── storage/                # Logs, cache
├── bin/                    # CLI scripts
├── vendor/                 # Composer dependencies
├── docker-compose.yml
├── Dockerfile
├── start.sh
└── bootstrap.php           # Application bootstrap
```

## Key Components

### Models
- `User` - Authentication, roles, permissions
- `Project` - SEO projects with status workflow
- `Plan` - Subscription plans
- `UserSubscription` - User-plan relationships
- `Role` / `Permission` - RBAC system
- `ActivityLog` - Audit trail
- `UserProfile` / `Session` / `SubscriptionHistory`

### Middleware
- `AuthMiddleware` - Require login
- `GuestMiddleware` - Redirect if logged in
- `PermissionMiddleware` - Check specific permission
- `RoleMiddleware` - Check role (admin, dev, support)

### SEO Controller
Dynamic routing for 23 categories:
```php
$seoCategories = [
    'on-page', 'technical', 'keywords', 'links', 'content',
    'local', 'international', 'schema', 'analytics', 'automation',
    'crawling', 'security', 'performance', 'social', 'audit',
    'ai', 'monitoring', 'ecommerce', 'experiments', 'logs', 'ux'
];

foreach ($seoCategories as $slug) {
    $seo->get("/{$slug}", [SeoController::class, 'section']);
}
```

## Docker Deployment

```bash
# Start all services
./start.sh

# View logs
docker-compose logs -f

# Stop
docker-compose down

# Database shell
docker-compose exec db mariadb -u metrics -pmetrics metrics

# Web shell
docker-compose exec web bash
```

## Development

```bash
# Install dependencies
composer install

# Run migrations (via admin panel or CLI)
# Visit /admin/dev/migrations

# Clear cache
# Visit /admin/dev/cache/clear

# Generate APP_KEY
php bin/generate-key.php
```

## Admin Panel

Access at `/admin` (requires admin/dev/support role):

- **Dashboard** - Overview stats
- **Users** - CRUD, bulk actions, login-as, permissions
- **Roles & Permissions** - Full RBAC management
- **Plans** - Subscription plan CRUD
- **Subscriptions** - Manage, extend, cancel
- **Analytics** - Users, revenue, subscriptions
- **Logs** - Activity, errors, clear
- **Settings** - General, email, security, API
- **Dev Tools** - Database, routes, migrations, queue, phpinfo

## API Endpoints

```
GET  /api/v1/plans           # List plans
GET  /api/v1/user            # Current user
POST /api/v1/seo/analyze     # SEO analysis
```

All API routes require authentication.

## License

MIT License - See [LICENSE](LICENSE)

---

**Metrics SEO Platform** - Automate your SEO. 📈