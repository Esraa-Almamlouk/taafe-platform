# Taafe (تعافٍ)

A donation platform for cancer patients. Patients apply for support, admins review them and open fundraising cases, and donors pay online to the cases they choose. Built with Laravel 10, with an Arabic interface.

![Fundraising cases](docs/screenshots/home.png)

## Features

- **Fundraising cases** with a goal, amount raised and progress bar
- **Online donations** through Libyan payment services (Sadad and Adfali, via Plutu)
- **Patient applications** — patients submit their details and medical information
- **Blog** for awareness articles and recovery stories
- **Admin dashboard** to manage patients, applications, cases, donors and posts

## Screenshots

| Case details and donation | Blog |
|---|---|
| ![Case](docs/screenshots/fundraiser.png) | ![Blog](docs/screenshots/posts.png) |

| Patient application | Admin dashboard |
|---|---|
| ![Application form](docs/screenshots/request.png) | ![Admin dashboard](docs/screenshots/admin-dashboard.png) |

| Patients (admin) | Cases (admin) |
|---|---|
| ![Patients](docs/screenshots/admin-patients.png) | ![Cases](docs/screenshots/admin-fundraisers.png) |

Screenshots use made-up demo data.

## Run it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set your database details in `.env`, then:

```bash
php artisan migrate
php artisan serve
```

To take donations, add your Plutu keys (`PLUTU_API_KEY`, `PLUTU_ACCESS_TOKEN`, `PLUTU_SECRET_KEY`) to `.env`.
