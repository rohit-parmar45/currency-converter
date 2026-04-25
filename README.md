````md
# Currency Converter

A full-stack currency conversion application built with **Laravel 12**, **Vue 3**, and **Inertia.js**.

This project was developed as a technical assessment with the goal of delivering a clean, practical, and production-style solution rather than overengineering the stack.

The application allows authenticated users to:

- View live exchange rates against USD
- Select and save up to 5 preferred currencies
- Request historical exchange-rate reports
- View completed reports in tables and charts
- Process reports asynchronously using queues and scheduled jobs

---

# Table of Contents

- Overview
- Tech Stack
- Architecture
- Features
- Installation
- Running the Application
- Queue & Scheduler
- Testing
- Project Structure
- Performance Decisions
- Future Improvements

---

# Overview

Instead of splitting the application into:

- Laravel API backend
- Separate Vue SPA frontend

This project uses **Laravel + Vue through Inertia.js**.

This keeps development fast, authentication simple, deployment cleaner, and omit unnecessary API boilerplate.

---

# Tech Stack

| Layer | Technology |
|------|------------|
| Backend | Laravel 12, PHP 8.2+ |
| Frontend | Vue.js 3 |
| Bridge | Inertia.js |
| Styling | Tailwind CSS |
| Charts | Chart.js |
| Database | MySQL |
| Queue | Laravel Queue |
| Scheduler | Laravel Task Scheduler |
| External API | CurrencyLayer |

---

# Architecture

## Backend (Laravel)

Responsible for:

- Authentication
- Validation
- Controllers
- Business logic
- Queue jobs
- Scheduler
- Database operations
- CurrencyLayer API integration

## Frontend (Vue.js)

Responsible for:

- Dashboard UI
- Forms
- Currency selector
- Tables
- Charts
- User interactions

## Inertia.js

Acts as the bridge between Laravel routes and Vue pages.

Laravel handles routing and data, Vue renders the page.

---

# Features

## Authentication

Implemented using Laravel Breeze with Inertia scaffolding.

Users can:

* Register
* Login
* Logout

---

## Currency Selection

Users can select up to **5 currencies**.

Examples:

* INR
* EUR
* GBP
* AED
* CAD

A searchable dropdown is used for better user experience.

---

## Live Conversion Rates

Displays real-time rates against USD.

Example:

| Currency | Rate  |
| -------- | ----- |
| INR      | 83.21 |
| EUR      | 0.91  |
| GBP      | 0.78  |

Rates are fetched through a dedicated service layer and cached to reduce API usage.

---

## Historical Report Requests

Users can generate reports using these supported combinations:

| Range    | Interval |
| -------- | -------- |
| 1 Year   | Monthly  |
| 6 Months | Weekly   |
| 1 Month  | Daily    |

Example:

* EUR — 1 Year — Monthly

---

## Background Processing

Reports are intentionally processed asynchronously.

Flow:

1. User submits report request
2. Request saved with `pending` status
3. Scheduler runs every 15 minutes
4. Queue job fetches historical data
5. Data stored in database
6. Report marked `completed`

This keeps requests fast and simulates real-world backend workflows.

---

## Charts

Completed reports are displayed using line charts.

Helpful for visualizing:

* Trends
* Growth
* Decline
* Volatility

---

# Installation

## Requirements

* PHP 8.2+
* Composer
* Node.js 18+
* npm
* MySQL

---

## Clone Project

```bash
git clone <repository-url>
cd currency-converter
```

---

## Install Dependencies

```bash
composer install
npm install
```

---

## Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` file:

```env
DB_CONNECTION=mysql
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

CURRENCY_LAYER_API_KEY=your_api_key
```

---

## Run Migrations

```bash
php artisan migrate
```

---

# Running the Application

Open separate terminals:

```bash
php artisan serve
npm run dev
php artisan queue:work
php artisan schedule:work
```

Application URL:

```text
http://localhost:8000
```

---

# Queue & Scheduler

## Queue Worker

Processes background jobs:

```bash
php artisan queue:work
```

## Scheduler

Runs recurring scheduled tasks:

```bash
php artisan schedule:work
```

## Production Cron Example

```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

---

# Testing

Run all tests:

```bash
php artisan test
```

Includes:

## Feature Tests

* CurrencyController
* ReportController
* ProcessReportRequest Job

## Unit Tests

* CurrencyLayerService
* Mocked HTTP responses

---

# Project Structure

```text
currency-converter/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Requests/
│   ├── Jobs/
│   ├── Models/
│   └── Services/
│
├── database/
│   └── migrations/
│
├── resources/
│   └── js/
│       ├── Components/
│       ├── Layouts/
│       └── Pages/
│
├── routes/
│   └── web.php
│
└── tests/
```

---

# Performance Decisions

CurrencyLayer free tier has monthly request limits.

To optimize usage:

| Data                 | Cache Duration |
| -------------------- | -------------- |
| Supported currencies | 24 Hours       |
| Live rates           | 30 Minutes     |
| Historical rates     | 30 Days        |

---

# Design Decisions

## Why Inertia.js?

Because this project did not require:

* Public API consumers
* Mobile apps
* Separate frontend hosting

Using Inertia reduced complexity and improved delivery speed.

## Why Queue Reports?

Historical data requests may take time.

Using queues keeps the application responsive.

## Why Scheduler Every 15 Minutes?

Represents batched processing often used in production systems.

---

# Future Improvements

If this were production-ready, next steps would include:

* Redis queue & cache
* Retry / backoff strategies
* Notifications (email/in-app)
* Role-based access control
* Monitoring dashboard
* CI/CD pipeline
* Docker support
* Cloud file exports
* Better analytics

---

# Final Note

This project demonstrates full-stack ownership across:

* Backend architecture
* Frontend development
* Async processing
* Database design
* Testing
* Real-world engineering tradeoffs

It was built with maintainability, clarity, and practical delivery in mind.

```
```
