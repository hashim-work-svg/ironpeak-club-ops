# IronPeak Club Ops — Membership, Billing & Club Management SaaS

A production-grade athletic club & membership operations platform built with **Laravel 13**, **Filament 5**, **Livewire**, **Tailwind CSS**, and **SQLite / MySQL**—customized and deployed by **Muhammad Hashim** ([hashim.me.uk](https://hashim.me.uk/)).

![IronPeak Club Ops Dashboard](./screenshots/preview.png)

![IronPeak Club Ops Members & Subscriptions](./screenshots/secondary.png)

## Highlights
- **Executive Club Telemetry Dashboard:** Real-time financial metrics, revenue vs. expense trends, active/expiring/expired subscription cohorts, and interactive date-range filtering.
- **Full Membership & Subscription Lifecycle:** Member directory, customizable plans & services, automatic renewal tracking, QR attendance check-ins, and enquiry/follow-up CRM pipelines.
- **Invoicing, Transactions & Expenses:** Automated invoice numbering, partial payments, refund ledger tracking, PDF document generation, and operational expense categorization.
- **Role-Based Access Control (Filament Shield):** Granular resource permissions, staff leave tracking, communication templates, and audit activity logs.

## Local Setup (SQLite Demo)
```bash
cp .env.example .env
# Set DB_CONNECTION=sqlite, DB_DATABASE=database/database.sqlite, CACHE_STORE=file, SESSION_DRIVER=file
touch database/database.sqlite
composer install
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan shield:generate --all --panel=admin --ignore-existing-policies
npm install && npm run build
php artisan serve --host=127.0.0.1 --port=4342
```
Default demo login: `admin@ironpeak.club` / `password`

## License & Attribution
Customized from the MIT-licensed **[lubusIN/gymie](https://github.com/lubusIN/gymie)** open-source Laravel & Filament template. The original MIT `LICENSE` is preserved in full.
