# Patient App — Laravel Learning Project

A healthcare patient management system built with Laravel 8 + MySQL on Laragon (Windows).
Built as a learning project for UnpaidRole startup onboarding.

---

## Stack

- **PHP** 7.4.19 (32-bit, do not upgrade — team requirement)
- **Laravel** 8.83.29
- **MySQL** 5.7.33
- **Laragon** 5.0.0 (local dev environment)
- **URL:** `http://patient-app.test`

---

## Setup

1. Clone the repo into `C:\laragon\www\patient-app`
2. Copy `.env.example` to `.env` and fill in DB credentials:
```
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=patient_app
DB_USERNAME=root
DB_PASSWORD=yourpassword
```
3. Create the database in MySQL:
```bash
mysql -u root -pyourpassword -e "CREATE DATABASE patient_app;"
```
4. Install dependencies and run migrations:
```bash
composer install
php artisan key:generate
php artisan migrate
```
5. Start Laragon (click Start All) and visit `http://patient-app.test`

---

## What's Been Built (Day 1)

### Patient CRUD
Full create/read/update/delete for patient records.

**Fields:** name, date of birth, diagnosis, assigned doctor

**Files created:**
- `app/Models/Patient.php` — Eloquent model with fillable fields
- `app/Http/Controllers/PatientController.php` — all 7 resource methods
- `database/migrations/2026_07_16_210236_create_patients_table.php` — patients table
- `resources/views/patients/index.blade.php` — list all patients
- `resources/views/patients/create.blade.php` — add new patient form
- `resources/views/patients/show.blade.php` — view single patient
- `resources/views/patients/edit.blade.php` — edit patient form
- `routes/web.php` — `Route::resource('patients', PatientController::class)`

**Test it:** `http://patient-app.test/patients`

---

## What's Next (Day 2)

### Auth + Roles (HIPAA-critical)

- [ ] Install Laravel Breeze — login/register/logout
- [ ] Run auth migrations
- [ ] Install Spatie Laravel Permission
- [ ] Create roles: `admin`, `doctor`, `nurse`
- [ ] Protect `/patients` route — redirect unauthenticated users to login
- [ ] Test role-based access

**Commands to run Day 2:**
```bash
composer require laravel/breeze
php artisan breeze:install blade
php artisan migrate

composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

---

## Roadmap (5-Day Plan)

| Day | Focus | Status |
|-----|-------|--------|
| Day 1 | Laravel setup + MySQL + Patient CRUD | Done |
| Day 2 | Auth (Breeze) + Roles (Spatie) | Pending |
| Day 3 | Connect roles to patient access + audit logging | Pending |
| Day 4 | Polish + validation + error handling | Pending |
| Day 5 | GitHub cleanup + README + team demo | Pending |

---

## Key Laravel Concepts Covered So Far

- **MVC structure** — Model, View, Controller
- **Eloquent ORM** — `Patient::all()`, `Patient::create()`, `$patient->update()`, `$patient->delete()`
- **Route model binding** — Laravel auto-fetches `Patient` from URL `{patient}`
- **Resource routes** — `Route::resource` creates 7 routes in one line
- **Blade templating** — `@foreach`, `@if`, `{{ }}`, `@csrf`, `@method('PUT')`
- **Migrations** — define and version-control DB schema
- **`.env`** — environment config, never committed to git

---

## HIPAA Notes (Building Toward)

- Patient data must be encrypted at rest (AES-256 via Laravel encrypter)
- Only authorized roles should access PHI (Spatie Permission)
- All access must be logged (Laravel Auditing package — Day 3)
- `.env` is gitignored — credentials never pushed to repo

---

## Resources

- [roadmap.sh/laravel](https://roadmap.sh/laravel)
- [LaravelDaily Roadmap](https://github.com/LaravelDaily/Laravel-Roadmap-Learning-Path)
- [Spatie Permission Docs](https://spatie.be/docs/laravel-permission)
- [Laravel 8 Docs](https://laravel.com/docs/8.x)
- [Laracasts](https://laracasts.com)
