# Expense Tracker (Laravel + Tailwind CSS + SQLite)

Premium responsive expense/income tracker with statistics and pie chart.

## Requirements

- PHP 8.3+
- Composer
- Node.js + npm

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
```

## Run app

```bash
php artisan serve
```

## Tailwind CSS

Using latest Tailwind CSS v4 (with @tailwindcss/vite and @tailwindcss/postcss).

## Features

- Expense CRUD
- Income CRUD
- Dashboard totals and balance
- Expense category pie chart
- Responsive Premium UI with Tailwind
