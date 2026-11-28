# NusaLearn

An interactive, SoloLearn-inspired educational web platform built with Laravel, aligned with **UN Sustainable Development Goal 4 (Quality Education)** to support structured, accessible K-12 learning for Indonesian students.

See [SPEC.md](./SPEC.md) for the full product specification, domain model, and team roadmap.

## Team

- David Pratama Chandra
- Gilbert Krisyanto 
- Jovian Aristo Uni 
- Yalvin Clay 
- Jordhy Alexander Wibisono 

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.3+)
- **Frontend:** Blade + Tailwind CSS v4 (`@tailwindcss/vite`)
- **Database:** SQLite (default for local dev; standard migrations compatible with MySQL/PostgreSQL)
- **Testing & Formatting:** Pest 5, Laravel Pint

## Current Status (Prototype / Demo Mode)

The app is currently running in **globally accessible Demo Mode** (no login or role gates yet) so the core learning flow and progression engine can be tested end to end:

- **Seeded Sample Courses:** 3 published K-12 Mathematics courses (*Addition Basics*, *Subtraction Basics*, *Multiplication Essentials*), each with 2 learning materials and 2–3 steps (`CourseSeeder`).
- **Sequential Progression:** Materials unlock sequentially within a course, and steps unlock sequentially within a material (`ProgressionService`).
- **Step Player:** Supports **Content** steps (Markdown text, optional image, optional privacy-enhanced YouTube embed) and **Multiple-Choice** review steps with retry-to-advance feedback and explanations.
- **Dashboard & Catalog:** Searchable/filterable catalog, "Continue Learning" spotlight, `%` progress bars, completion badges, and progress reset (`POST /progress/reset`).

### Planned Next
- Authentication & user roles (`Learner` / `Admin`)
- `wire:navigate` (Livewire) for SPA-like page transitions
- Admin CRUD panel for courses, learning materials, and steps

## Local Setup

```fish
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
```

Start the development server:

```fish
composer run dev
```

Or run Laravel's built-in server directly:

```fish
php artisan serve
npm run dev
```

## Running Tests & Code Style

```fish
php artisan test --compact
vendor/bin/pint --dirty --format agent
```

## Project Structure

- `app/Enums/` — `UserRole`, `CourseSubject`, `CourseLevel`, `StepType`
- `app/Models/` — `User`, `Course`, `LearningMaterial`, `Step`, `CourseEnrollment`, `UserMaterialProgress`, `UserStepProgress`
- `app/Services/ProgressionService.php` — Enrollment, sequential unlocking, quiz checking, completion syncing, and progress reset
- `app/Http/Controllers/` — `HomeController`, `DashboardController`, `CourseController`, `LearningMaterialController`, `StepController`, `ProgressResetController`
- `resources/views/` — Layouts (`components/layouts/app.blade.php`, `components/layouts/player.blade.php`) and page views (`home`, `dashboard`, `catalog`, `courses`, `materials`, `steps`)
- `database/seeders/CourseSeeder.php` — Idempotent sample K-12 course seeder
- `tests/Feature/LearningFlowTest.php` — Pest feature tests for catalog, sequential locking, quiz retry-to-advance, completion, and reset
