# Electrica – Laravel

Laravel 12 conversion of the "Electrica" PHP template.

## Run
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```
Open http://127.0.0.1:8000

## Structure
- `routes/web.php` – clean URLs (`/about`, `/services`, `/shop`, `/cart` …), one named route per old `.php` page
- `resources/views/layouts/app.blade.php` – shared layout (head, preloader, header, page title, footer, scripts)
- `resources/views/partials/header/*` – 5 home headers + inner header + menu
- `resources/views/partials/home1..5/*` – home page sections
- `resources/views/pages/*` – all pages (`@extends('layouts.app')`)
- `public/{css,js,images,fonts}` – original assets, same folder layout
- `ContactController` + `ContactMessage` mail – replaces `includes/sendmail.php` (PHPMailer)

## Contact form
Set SMTP in `.env` (`MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`)
and the recipient in `CONTACT_TO_ADDRESS`. Default mailer is `log` (mails are written to `storage/logs/laravel.log`).

## Admin panel
Login: `/admin/login` (default `admin@castman.com` / `Admin@12345` – change it from *Change Password* after the first login).

Setup (XAMPP/MySQL):
1. Create an empty database named `castman` in phpMyAdmin.
2. In `.env` check `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
3. `php artisan migrate --seed`

Modules: Dashboard, Products (+ extra gallery images), Product Categories, Services, Blogs, Banners (home slider), Gallery / Projects, Testimonials, Enquiries (contact form messages are saved here).

Frontend: the original design is untouched. Each list/detail page shows the admin content when it exists and keeps the original sample content while the table is empty.
Uploads are saved in `public/uploads/`.
