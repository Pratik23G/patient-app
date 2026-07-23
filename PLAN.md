# Patient App — 5-Day Build Plan

Healthcare patient management app for UnpaidRole startup.
Stack: Laravel 8 + MySQL + Laragon (Windows, PHP 7.4 32-bit — do not change)

---

## Day 1 — Laravel Setup + Patient CRUD ✅ DONE

- Installed Laravel 8 in `C:\laragon\www\patient-app`
- Connected MySQL (DB: `patient_app`, password set)
- Built full Patient CRUD (create, read, update, delete)
- Fields: name, dob, diagnosis, assigned_doctor
- Pushed to GitHub: `github.com/Pratik23G/patient-app`
- URL: `http://patient-app.test/patients`

---

## Day 2 — Auth + Roles ✅ DONE

- Installed Laravel Breeze (blade). Login/register/logout/dashboard working.
- **IMPORTANT:** Breeze scaffolding assumed Vite + modern Node; project uses laravel-mix + Node 14. `npm run dev` would not build. Fix: switched `layouts/app.blade.php` and `layouts/guest.blade.php` to load **Tailwind + Alpine from CDN**. No npm build step needed — do NOT run `npm run dev`.
- Breeze OVERWROTE `routes/web.php` and wiped the Day 1 patients route. Re-added: `Route::resource('patients', PatientController::class)->middleware('auth');`
- `/patients` now redirects to /login when logged out (verified in incognito). ✅
- Installed Spatie Permission 5.11. Added `HasRoles` trait to User model.
- Created `RoleSeeder` → seeded roles: admin, doctor, nurse. ✅
- Registered user: Pratik.

### Next up before Day 3: assign Pratik the admin role (tinker):
`php artisan tinker` then: `App\Models\User::first()->assignRole('admin');`

---

## Day 2 (original notes) — Auth + Roles (HIPAA-critical)

**Goal:** Only logged-in users with the right role can see patient data.

### Auth (Laravel Breeze)
```bash
composer require laravel/breeze
php artisan breeze:install blade
php artisan migrate
```
- Gives login, register, logout, dashboard pages out of the box

### Roles (Spatie Permission)
```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```
- Create roles: `admin`, `doctor`, `nurse`
- Add middleware to protect `/patients` route
- Only logged-in users can access patient records

### Done when:
- Visiting `/patients` without login redirects to login page
- After login, patient list is visible
- Roles are seeded in the database

---

## Day 3 — Role-Based Access + Audit Logging ✅ DONE

Scope decision: kept it simple — doctor can edit ALL patients (skipped per-doctor ownership / doctor_id schema change). admin=full, doctor=view+add/edit, nurse=view-only.

- Registered Spatie `role` middleware in `app/Http/Kernel.php` (v5 namespace: `Spatie\Permission\Middlewares\` — PLURAL). If missing → 500.
- `PatientController` constructor guards: `role:admin|doctor` on create/store/edit/update; `role:admin` on destroy. Server-side, not just UI.
- `resources/views/patients/index.blade.php`: wrapped Add in `@hasanyrole('admin|doctor')`, Edit in `@hasanyrole('admin|doctor')`, Delete in `@role('admin')`.
- Installed `owen-it/laravel-auditing` v13.7. Published config + migration, created `audits` table.
- `Patient` model: `implements Auditable`, `use \OwenIt\Auditing\Auditable;`, and `$auditEvents = ['created','updated','deleted','retrieved']` — 'retrieved' logs VIEWS too (verbose but HIPAA-complete).
- VERIFIED: nurse sees View only; nurse hitting /patients/2/edit → 403; admin edits fine; audits table logs user_id + event + url + ip + timestamp. ✅

Note: to test roles, swap own role in tinker: `App\Models\User::first()->syncRoles('nurse')` then back to 'admin'.

---

## Day 3 (original notes) — Role-Based Access + Audit Logging

**Goal:** Each role sees only what they're allowed to. All access is logged.

### Role restrictions
- `admin` — full access (view, add, edit, delete)
- `doctor` — view and edit their own patients only
- `nurse` — view only, no edit or delete

### Audit logging (HIPAA requirement)
```bash
composer require owen-it/laravel-auditing
```
- Every time a patient record is viewed, edited, or deleted — log who did it and when
- Logs stored in `audits` table in MySQL

### Done when:
- Doctor cannot delete a patient
- Nurse sees no Edit/Delete buttons
- Audit log records every action with user ID + timestamp

---

## Day 4 — Polish + Security Hardening

**Goal:** App is clean, validated, and closer to production-ready.

### Validation
- All form inputs validated server-side
- Error messages shown on forms
- No empty or malformed data can be saved

### Security
- Encrypt sensitive fields (diagnosis) using Laravel's `encrypt()`/`decrypt()`
- Confirm `.env` is in `.gitignore` (never push DB password)
- Add CSRF protection check on all forms (already done via `@csrf`)

### UI cleanup
- Add basic layout with navbar (Blade layout template)
- Show logged-in user's name and role
- Add logout button

### Done when:
- Submitting empty form shows validation errors
- Diagnosis field is stored encrypted in DB
- App looks presentable enough to demo

---

## Day 5 — GitHub Cleanup + Team Demo

**Goal:** Code is clean, documented, and ready to show team lead.

### GitHub
- Clean up commits
- Make sure `.env` is NOT in repo
- Update README with setup instructions for teammates

### What to demo to team lead
1. Register/login as different roles
2. Show patient list (only visible when logged in)
3. Add a new patient
4. Show audit log of who accessed what
5. Show role restriction (nurse can't edit/delete)

### You should be able to explain:
- What a migration does
- What the controller methods do (index, store, show, update, destroy)
- How routes connect to controllers
- What middleware does
- Why roles matter for HIPAA

---

## Context for AI / Next Session

When continuing this project, share this file and say:
> "We are building a Laravel 8 patient app on Laragon Windows with PHP 7.4 (32-bit, do not change).
> Day 1 is done. Start from Day X."

Repo: `github.com/Pratik23G/patient-app`
Local path: `C:\laragon\www\patient-app`
DB: `patient_app` on localhost MySQL 5.7