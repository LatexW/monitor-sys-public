# User Activity Tracking & Inactivity Monitoring System

Laravel-based system for tracking user activities and monitoring inactivity with automatic logout and penalty management.

## Features

- **Activity Logging**: Tracks all CRUD operations, logins, uploads/downloads with IP, device, and browser info
- **Inactivity Monitoring**: Progressive warnings (Alert → Warning → Auto Logout + Penalty)
- **Admin Dashboard**: User statistics, activity logs, penalties, and idle sessions
- **User Management**: Full CRUD with profile image upload/download
- **Settings Management**: Configurable idle timeout and monitoring permissions
- **Role-Based Access**: User/Admin authentication

## Tech Stack

- **Backend**: Laravel 12.x, PHP 8.3+
- **Frontend**: Blade, Tailwind CSS, Vanilla JavaScript
- **Database**: SQLite (configurable)
- **Deployment**: GitHub Actions with SSH

## Quick Start

```bash
# Clone repository
git clone https://github.com/yourusername/monitor-sys.git
cd monitor-sys

# Install dependencies
composer install
npm install && npm run build

# Configure environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate --seed

# Start server
php artisan serve
```

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- SQLite (or MySQL/PostgreSQL)

## License

MIT
