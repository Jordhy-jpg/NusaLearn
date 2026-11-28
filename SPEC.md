# NusaLearn — Project Specification

> **SDG 4: Quality Education** — An interactive, SoloLearn-inspired educational web platform built with Laravel to provide structured, accessible learning resources for Indonesian K-12 students.

---

## 1. Project Overview

### 1.1 Background & Mission
Grounded in **UN Sustainable Development Goal 4 (Quality Education)** and Indonesia's educational disparities highlighted in recent research (Wirandana & Khoirunurrofik, 2024; Aditia & Széll, 2025), **NusaLearn** delivers bite-sized, structured learning experiences across core subjects where urban-rural achievement gaps are most prominent: **Mathematics**, **Science**, and **Reading/Literacy**.

### 1.2 Target Audience & Language
- **Target Learners:** Indonesian K-12 students (primary & secondary levels).
- **Subjects:** Mathematics, Science, and Reading/Literacy.
- **Language:** English UI with Indonesian educational context (designed to be cleanly extensible to Bahasa Indonesia in the future).

---

## 2. Tech Stack & Architecture

| Layer | Technology | Notes |
| --- | --- | --- |
| **Backend** | Laravel 13 (PHP 8.3+) | Standard MVC, Form Requests, Policies, Eloquent ORM |
| **Frontend Templates** | Pure Blade | Reusable Blade components (`<x-layout>`, `<x-course-card>`, etc.) |
| **Styling** | Tailwind CSS v4 (`@tailwindcss/vite`) | Already configured in `package.json` & `vite.config.js` |
| **Navigation / Interactivity** | Livewire (lightweight) | Primarily for `wire:navigate` (SPA-like transitions without full page reloads) and smooth step/quiz submission |
| **Database** | SQLite (default local dev) | Standard Laravel migrations compatible with MySQL & PostgreSQL |
| **Media Storage** | Laravel `public` disk + YouTube embeds | Local image uploads (`storage/app/public`) + privacy-enhanced YouTube iframes |
| **Testing** | Pest 5 (`pestphp/pest`) | Feature tests for auth, progression rules, quiz validation, and admin CRUD |
| **Code Style** | Laravel Pint | Run `vendor/bin/pint --dirty` before committing |

---

## 3. User Roles & Permissions

The platform has two authenticated roles (`learner` and `admin`) plus unauthenticated `guest` visitors.

| Capability | Guest | Learner | Admin |
| --- | :---: | :---: | :---: |
| View Landing Page | Yes | Yes | Yes |
| Browse & search Learning Catalog | Yes | Yes | Yes |
| View Course & Material Detail pages (preview) | Yes | Yes | Yes |
| Register / Log in | Yes | — | — |
| Access Dashboard & enrolled course progress | No (redirect to Login) | Yes | Yes |
| Start courses, view Learning Steps & submit quizzes | No (prompted to Login) | Yes | Yes |
| Edit own profile (name, email, password) | No | Yes | Yes |
| Access Admin Panel (`/admin/*`) | No | No (`403`) | Yes |
| Create / Edit / Delete / Reorder Courses, Materials & Steps | No | No | Yes |

---

## 4. Core User Flows

### 4.1 Learner Flow (PDF Flow + SoloLearn Progression)

```mermaid
flowchart TD
    A[Landing Page] --> B{Authenticated?}
    B -- No --> C[Browse Catalog Preview]
    C --> D[Click 'Start Course' or 'Sign Up / Login']
    D --> E[Sign Up / Login]
    E --> F[Dashboard]
    B -- Yes --> F[Dashboard]

    F --> G[Learning Catalog]
    F -- Continue Learning --> J[Step Player]
    G -- Search / Filter & Select Course --> H[Course Detail Page]
    H -- Select Unlocked Material --> I[Material Detail Page]
    I -- Start / Continue Material --> J[Step Player]

    J --> K{Step Type}
    K -- Content Step --> L[Read text/images/video & Click 'Continue']
    K -- Multiple-Choice Step --> M[Select Answer & Submit]
    M -- Incorrect --> N[Show Feedback & Retry] --> M
    M -- Correct --> O[Show Explanation & Unlock Next Step]

    L --> P{More Steps in Material?}
    O --> P
    P -- Yes --> J
    P -- No --> Q[Material Finish Screen]

    Q --> R{Return Destination}
    R -- Next Material --> I
    R -- Back to Dashboard --> F
    R -- Back to Learning Catalog --> G
```

### 4.2 Admin Authoring Flow
1. Admin logs in and navigates to `/admin`.
2. Admin creates or selects a **Course** (title, subject, level, description, thumbnail, publish status).
3. Inside a course, Admin manages its ordered list of **Learning Materials** (title, description, learning objectives, order).
4. Inside a learning material, Admin manages its ordered list of **Steps** (choosing either `content` or `multiple_choice`, editing content/media/options, and reordering steps).

---

## 5. Domain Model & Database Schema

### 5.1 Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ COURSE_ENROLLMENTS : enrolls_in
    USERS ||--o{ USER_MATERIAL_PROGRESS : completes
    USERS ||--o{ USER_STEP_PROGRESS : completes
    USERS ||--o{ COURSES : authors

    COURSES ||--o{ LEARNING_MATERIALS : contains
    COURSES ||--o{ COURSE_ENROLLMENTS : has
    LEARNING_MATERIALS ||--o{ STEPS : contains
    LEARNING_MATERIALS ||--o{ USER_MATERIAL_PROGRESS : tracked_by
    STEPS ||--o{ USER_STEP_PROGRESS : tracked_by
```

### 5.2 Table Definitions

#### `users` (extends default Laravel migration)
| Column | Type | Constraints / Notes |
| --- | --- | --- |
| `id` | `bigint` | PK |
| `name` | `string` | Required |
| `email` | `string` | Unique, required |
| `password` | `string` | Hashed |
| `role` | `string` | Default `'learner'`; values: `learner`, `admin` (backed PHP Enum `UserRole`) |
| `remember_token` | `string` | Nullable |
| `created_at` / `updated_at` | `timestamp` | Standard timestamps |

#### `courses`
| Column | Type | Constraints / Notes |
| --- | --- | --- |
| `id` | `bigint` | PK |
| `slug` | `string` | Unique, used in route model binding |
| `title` | `string` | e.g., *"Algebra Foundations"* |
| `description` | `text` | Short overview shown in catalog & detail page |
| `subject` | `string` | Backed Enum `CourseSubject`: `mathematics`, `science`, `reading` |
| `level` | `string` | Backed Enum `CourseLevel`: `elementary`, `junior_high`, `senior_high` |
| `thumbnail_path` | `string` | Nullable; relative path on `public` disk |
| `is_published` | `boolean` | Default `false`; unpublished courses hidden from learners/guests |
| `created_by` | `foreignId` | Nullable FK -> `users.id` (`nullOnDelete`) |
| `created_at` / `updated_at` | `timestamp` | Standard timestamps |

#### `learning_materials`
| Column | Type | Constraints / Notes |
| --- | --- | --- |
| `id` | `bigint` | PK |
| `course_id` | `foreignId` | FK -> `courses.id` (`cascadeOnDelete`) |
| `slug` | `string` | Unique per course (`unique(['course_id', 'slug'])`) |
| `title` | `string` | e.g., *"Understanding Linear Equations"* |
| `description` | `text` | Overview displayed on Material Detail Page |
| `learning_objectives` | `json` | Array of bullet-point strings shown on Material Detail Page |
| `order` | `unsignedInteger` | 1-based sequence within the course |
| `created_at` / `updated_at` | `timestamp` | Standard timestamps |

#### `steps`
| Column | Type | Constraints / Notes |
| --- | --- | --- |
| `id` | `bigint` | PK |
| `learning_material_id` | `foreignId` | FK -> `learning_materials.id` (`cascadeOnDelete`) |
| `type` | `string` | Backed Enum `StepType`: `content`, `multiple_choice` (extensible) |
| `title` | `string` | Step heading |
| `order` | `unsignedInteger` | 1-based sequence within the learning material |
| `body` | `text` | Nullable; Markdown explanation text (used by `content` steps) |
| `image_path` | `string` | Nullable; uploaded illustration path on `public` disk |
| `video_url` | `string` | Nullable; YouTube URL (parsed into embed ID at render time) |
| `question_prompt` | `text` | Nullable; required when `type = multiple_choice` |
| `options` | `json` | Nullable; array of 2–4 answer choice strings (`multiple_choice`) |
| `correct_option_index` | `unsignedTinyInteger` | Nullable; 0-based index into `options` (`multiple_choice`) |
| `explanation` | `text` | Nullable; feedback shown after answering (`multiple_choice`) |
| `created_at` / `updated_at` | `timestamp` | Standard timestamps |

> **Review Session Design (One Question = One Step):** Each multiple-choice question is stored as its own `steps` row (`type = multiple_choice`). A multi-question review session is simply multiple consecutive `multiple_choice` steps (grouped at the end of a material or interleaved after concept steps). This keeps the SoloLearn-style one-card-per-screen UX, requires no extra question tables, and lets learners resume mid-review via `user_step_progress`.
>
> **Extensibility Note:** Adding new step types later (e.g., `fill_in_the_blank`, `matching`) only requires adding a new case to `StepType` and either a `payload` JSON column or type-specific fields without breaking existing `content` and `multiple_choice` steps.

#### `course_enrollments`
| Column | Type | Constraints / Notes |
| --- | --- | --- |
| `id` | `bigint` | PK |
| `user_id` | `foreignId` | FK -> `users.id` (`cascadeOnDelete`) |
| `course_id` | `foreignId` | FK -> `courses.id` (`cascadeOnDelete`) |
| `enrolled_at` | `timestamp` | Set automatically when learner starts a course |
| `completed_at` | `timestamp` | Nullable; set when all materials in the course are completed |
| Unique Index | `unique(['user_id', 'course_id'])` | One enrollment record per user per course |

#### `user_material_progress`
| Column | Type | Constraints / Notes |
| --- | --- | --- |
| `id` | `bigint` | PK |
| `user_id` | `foreignId` | FK -> `users.id` (`cascadeOnDelete`) |
| `learning_material_id` | `foreignId` | FK -> `learning_materials.id` (`cascadeOnDelete`) |
| `completed_at` | `timestamp` | Set when all steps in the material are completed |
| Unique Index | `unique(['user_id', 'learning_material_id'])` | One completion record per user per material |

#### `user_step_progress`
| Column | Type | Constraints / Notes |
| --- | --- | --- |
| `id` | `bigint` | PK |
| `user_id` | `foreignId` | FK -> `users.id` (`cascadeOnDelete`) |
| `step_id` | `foreignId` | FK -> `steps.id` (`cascadeOnDelete`) |
| `attempts_count` | `unsignedInteger` | Default `0`; incremented on multiple-choice submissions |
| `completed_at` | `timestamp` | Nullable; set when content step is continued or quiz answered correctly |
| Unique Index | `unique(['user_id', 'step_id'])` | One progress record per user per step |

---

## 6. Progression & Unlocking Rules

All progression checks must be enforced **server-side** (in a dedicated `ProgressionService` / Policy) so locked steps or materials cannot be bypassed by editing URLs.

1. **Auto-Enrollment:**
   - When an authenticated learner clicks **"Start Course"** or opens the first material of a published course, a `course_enrollments` record is created automatically (`firstOrCreate`).
2. **Material Unlocking (Sequential within a Course):**
   - Material #1 (`order = 1`) is always unlocked for enrolled learners.
   - Material #N (`order > 1`) is unlocked if and only if Material #(N-1) has a `user_material_progress.completed_at` timestamp for that user.
   - Completed materials remain unlocked and can be revisited at any time.
3. **Step Unlocking (Sequential within a Material):**
   - Step #1 (`order = 1`) of an unlocked material is always unlocked.
   - Step #K (`order > 1`) is unlocked if and only if Step #(K-1) has a `user_step_progress.completed_at` timestamp for that user.
   - Completed steps remain accessible for review.
4. **Completing a `content` Step:**
   - Learner views the Markdown text, optional illustration, and optional embedded YouTube video, then clicks **"Continue"**.
   - Server marks `user_step_progress.completed_at = now()` and redirects to the next step (or the **Finish** page if it was the last step).
5. **Completing a `multiple_choice` Step (Retry-to-Advance):**
   - Learner selects an option and submits.
   - Server increments `attempts_count`.
   - **If incorrect:** returns immediate feedback (*"Not quite — try again!"*) without marking the step complete; learner can retry immediately.
   - **If correct:** marks `user_step_progress.completed_at = now()`, displays the step's `explanation` with a **"Continue"** button to advance to the next step.
6. **Completing a Material & Course:**
   - When the final step of a material is completed, `user_material_progress.completed_at` is recorded and the learner is shown the **Material Finish** page.
   - If all materials in the course are now completed, `course_enrollments.completed_at` is recorded, unlocking the **Course Completion Badge / Summary** on the Finish screen and Dashboard.
7. **Progress Percentage Calculation:**
   - Course progress `%` = `(completed_steps_in_course / total_steps_in_course) * 100` (rounded to nearest integer), providing smooth feedback after every single step rather than only after whole materials.

---

## 7. Pages, Routes & UI Specification

All internal links use Livewire's `wire:navigate` attribute to eliminate full page reloads while keeping standard Blade views.

### 7.1 Public Routes
| Method & URI | Route Name | Purpose & Key UI Elements |
| --- | --- | --- |
| `GET /` | `home` | **Landing Page:** Hero explaining NusaLearn & SDG 4 mission, featured courses preview, clear Sign Up / Login / Browse Catalog CTAs |
| `GET /catalog` | `catalog.index` | **Learning Catalog:** Search bar (title/description), filter pills/dropdowns by **Subject** (`Math`, `Science`, `Reading`) and **Level** (`Elementary`, `Junior High`, `Senior High`), responsive course card grid with material count & user's progress bar (if logged in) |
| `GET /courses/{course:slug}` | `courses.show` | **Course Detail Page:** Course overview, overall progress bar (if enrolled), vertical SoloLearn-style sequence of Learning Materials showing **Completed / Current / Locked** states |
| `GET /courses/{course:slug}/materials/{material:slug}` | `materials.show` | **Material Detail Page:** Title, description, bulleted **Learning Objectives**, step count breakdown (e.g., *"3 Content Steps • 2 Review Questions"*), and **"Start / Continue Material"** button (guests redirected to Login) |

### 7.2 Authentication & Profile Routes
| Method & URI | Route Name | Purpose |
| --- | --- | --- |
| `GET /register` / `POST /register` | `register` | Sign Up form (name, email, password, confirm password) -> redirects to Dashboard |
| `GET /login` / `POST /login` | `login` | Login form (email, password, remember me) -> redirects to intended URL or Dashboard |
| `POST /logout` | `logout` | Logs out user -> redirects to Landing Page |
| `GET /profile` / `PATCH /profile` | `profile.edit` / `profile.update` | Update name, email, and password |

### 7.3 Learner Routes (`auth` middleware)
| Method & URI | Route Name | Purpose & Key UI Elements |
| --- | --- | --- |
| `GET /dashboard` | `dashboard` | **Dashboard:** Welcome message, **"Continue Learning"** card (jumps directly to the learner's next incomplete step), summary stats (courses enrolled, materials completed, courses completed), grid of enrolled courses with `%` progress bars & completion badges, CTA to explore Learning Catalog |
| `GET /courses/{course:slug}/materials/{material:slug}/steps/{step}` | `steps.show` | **Step Player:** Distraction-free focused layout with top progress bar (Step X of Y), step content (Markdown + image + YouTube embed) or multiple-choice card, Back/Next controls |
| `POST /courses/{course:slug}/materials/{material:slug}/steps/{step}/complete` | `steps.complete` | Handles `content` step completion and `multiple_choice` answer checking with instant feedback |
| `GET /courses/{course:slug}/materials/{material:slug}/finish` | `materials.finish` | **Finish Page:** Completion celebration, summary of what was learned, optional Course Completion Badge (if last material), and Return Destination buttons: **Next Material** (if available), **Back to Dashboard**, and **Back to Learning Catalog** |

### 7.4 Admin Routes (`auth` + `admin` middleware, `/admin` prefix)
| Resource | Routes | Capabilities |
| --- | --- | --- |
| **Admin Dashboard** | `GET /admin` | High-level counts (users, courses, materials, steps, enrollments) & quick links |
| **Courses CRUD** | `GET/POST/PUT/DELETE /admin/courses` | List, create, edit, delete, publish/unpublish courses, upload course thumbnail |
| **Materials CRUD** | Nested under `/admin/courses/{course}/materials` | Create, edit, delete, manage learning objectives, reorder (`Move Up` / `Move Down`) |
| **Steps CRUD** | Nested under `/admin/materials/{material}/steps` | Create, edit, delete `content` or `multiple_choice` steps, upload step image, set YouTube URL, manage options/correct answer/explanation, reorder (`Move Up` / `Move Down`) |

---

## 8. Media, Content & Security Guidelines

- **Image Uploads:**
  - Store thumbnails in `storage/app/public/thumbnails` and step illustrations in `storage/app/public/steps`.
  - Run `php artisan storage:link` during setup.
  - Validate with `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` (2 MB max). Delete old files when replaced or deleted.
- **YouTube Embeds:**
  - Validate URLs against standard YouTube patterns (`youtube.com/watch?v=...`, `youtu.be/...`, `youtube.com/embed/...`).
  - Extract the 11-character video ID in a helper/accessor and render using `https://www.youtube-nocookie.com/embed/{videoId}` inside a responsive `aspect-video` container. Never render raw user-supplied `<iframe>` tags.
- **Markdown Rendering:**
  - Render step `body` with Laravel's `Str::markdown($step->body, ['html_input' => 'strip', 'allow_unsafe_links' => false])` to prevent XSS.
- **Authorization:**
  - Protect `/admin/*` with a dedicated `EnsureUserIsAdmin` middleware (returns `403 Forbidden` for non-admins).
  - Never expose `correct_option_index` in HTML attributes or client-side JS before the learner answers correctly.

---

## 9. Seeded Demo Content Plan

To make the platform immediately testable and demo-ready, `DatabaseSeeder` will seed:
1. **Demo Accounts:**
   - Admin: `admin@nusalearn.test` / `password`
   - Learner: `student@nusalearn.test` / `password`
2. **3 Published K-12 Courses** (one per core subject):
   - **Mathematics (Junior High):** *Linear Equations & Everyday Problem Solving* — 3 Learning Materials, 4–5 steps each (mix of concept explanations, illustrations/videos, and multiple-choice checks).
   - **Science (Junior High):** *Ecosystems & Energy Flow in Indonesia* — 3 Learning Materials, 4–5 steps each.
   - **Reading & Literacy (Elementary/Junior High):** *Critical Reading & Finding Main Ideas* — 2–3 Learning Materials, 4–5 steps each.

---

## 10. Suggested Work Breakdown (Team of 5)

To let all 5 team members work in parallel with minimal merge conflicts:

| Member | Ownership Area | Key Deliverables |
| --- | --- | --- |
| **Member 1** | Core Schema, Models & Seeders | Migrations, Eloquent models + relationships, PHP Enums (`UserRole`, `CourseSubject`, `CourseLevel`, `StepType`), factories, `DatabaseSeeder` with 3 demo courses |
| **Member 2** | Auth, Profile & Landing Page | Register/Login/Logout controllers & Blade views, `EnsureUserIsAdmin` middleware, Profile edit page, Landing page, shared app layout + `wire:navigate` setup |
| **Member 3** | Catalog, Course/Material Detail & Dashboard | Catalog with search & subject/level filters, Course Detail roadmap view, Material Detail page, Learner Dashboard ("Continue Learning", progress bars, completion badges) |
| **Member 4** | SoloLearn Step Player & Progression Engine | `ProgressionService` (sequential unlock rules, auto-enrollment, % calculation), Step Player UI (Markdown + image + YouTube embed + multiple-choice retry-to-advance), Finish screen |
| **Member 5** | Admin CRUD Panel & Media Handling | Admin Dashboard, Courses/Materials/Steps CRUD controllers & Form Requests, image upload/cleanup, step/material reordering, Pest feature tests for admin flows |

---

## 11. Testing Strategy (Pest 5)

Each module should include Pest feature tests under `tests/Feature/`:
- **Auth & Access Control:** Guest redirects, login/register flows, learner blocked (`403`) from `/admin/*`.
- **Catalog & Filtering:** Published vs unpublished course visibility, search & subject/level filter accuracy.
- **Progression Rules:** Auto-enrollment on course start, sequential locking of steps and materials, `403`/redirect when attempting to skip ahead, revisiting completed steps.
- **Multiple-Choice Review:** Wrong answer increments attempts and does not complete step; correct answer completes step and unlocks next step; finishing final step marks material (and course, if last material) complete.
- **Admin CRUD:** Creating/updating/deleting/reordering courses, materials, and steps; validation rules for image uploads and YouTube URLs.

---

## 12. Future Roadmap (Post-MVP)

Once the core platform is complete, the architecture supports clean expansion into:
1. **Additional Step Types:** Fill-in-the-blank, drag-and-drop ordering, and end-of-material scored exams.
2. **Gamification:** XP points per step, daily learning streaks, and leaderboards.
3. **Bilingual Support:** English / Bahasa Indonesia UI & content switcher.
4. **Downloadable Certificates:** PDF completion certificates for finished courses.
5. **Email Verification & Password Reset:** Full account lifecycle via Laravel notifications.
