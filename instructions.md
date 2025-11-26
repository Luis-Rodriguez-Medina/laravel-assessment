## Dreamers Laravel Assessment — Instructions

This repository contains:
- `estimates.csv`: task breakdown, estimates, and logged time
- `scripts/`: helper scripts to scaffold and apply the Laravel app
- `laravel-src/`: application code (migrations, models, controllers, resources, routes, seeders) ready to be copied into a Laravel skeleton

You will install a fresh Laravel app into `server/` and then copy the prepared code in `laravel-src/` over it.

### Prerequisites
- PHP 8.2+
- Composer
- MySQL 8+ (or MariaDB compatible)
- OpenSSL extension, PDO, Mbstring, Tokenizer, XML, Ctype, JSON (standard PHP setup for Laravel)

### Quick Start
1) Clone and enter the repo
- Windows PowerShell:
```
git clone <your-repo-url> assessment
cd assessment
```

2) Scaffold Laravel into `server/`
- If you already have Composer installed:
```
scripts/setup.ps1
```
This will:
- Create `server/` using `composer create-project laravel/laravel server`
- Install Sanctum

If you don't have Composer in PATH, install from `https://getcomposer.org/` and rerun the script.

3) Apply the prepared code onto the Laravel app
```
scripts/apply-code.ps1
```
This copies everything from `laravel-src/` into `server/` (overwrites when needed).

4) Environment configuration
- Copy `.env.example` to `.env` inside `server/` and set your DB credentials:
```
APP_NAME=Dreamers
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dreamers
DB_USERNAME=root
DB_PASSWORD=your_password
```
- Generate key:
```
cd server
php artisan key:generate
```

5) Migrate and seed
```
php artisan migrate --seed
```
The seeders create:
- One executive user
- A couple of teams (with one manager each and associates)
- Projects and team assignments
- Some advisor assignments
- Sample reviews

6) Run the API
```
php artisan serve
```
API will be available at `http://127.0.0.1:8000`.

### Authentication
Sanctum is used for token auth.
- Login:
```
POST /api/login
{ "email": "exec@example.com", "password": "password" }
```
Response includes an access token. Send it as:
```
Authorization: Bearer <token>
```

### Roles and Access
- Users can have a global role:
  - `executive`: can create users, teams, projects, assign users to teams, assign teams to projects, assign advisors, see all reviews, delete any review (but cannot edit others' reviews)
  - regular employee (global role null): permissions are defined per-team membership (`manager` or `associate` stored on the team membership pivot)
- Team membership:
  - Each team has exactly one manager and multiple associates
- Projects:
  - Many-to-many with teams (a project can have multiple teams; a team can work on multiple projects)
- Advisors:
  - Managers or associates can be added as temporary advisors to projects (even if they’re from other teams)

### Reviews and Visibility
- Users can review:
  - A project they’re actively on through their team, or as an advisor on that project
  - A teammate or their manager (user reviews)
- All users can edit/delete their own reviews
- Executives can delete any review (but not edit others’)
- Visibility:
  - Executives: see all reviews and the reviewer’s name
  - Managers: see their own reviews, their team members’ reviews, and reviews on their team’s projects
  - Associates: see their own reviews and reviews on their team’s projects
  - Advisors on a project: see that project’s reviews and can leave a project review
  - For all non-executives: reviewer name is hidden in responses

### API Endpoints (summary)
- Auth
  - `POST /api/login` — returns Sanctum token
- Exec-only management
  - `POST /api/users` — create user (executive only)
  - `POST /api/teams` — create team
  - `POST /api/projects` — create project
  - `POST /api/teams/{team}/users` — assign user to team with role (manager|associate)
  - `POST /api/projects/{project}/teams` — attach team to project
  - `POST /api/projects/{project}/advisors` — add advisor (user_id)
- Reviews
  - `GET /api/projects/{project}/reviews`
  - `POST /api/projects/{project}/reviews`
  - `GET /api/users/{user}/reviews`
  - `POST /api/users/{user}/reviews`
  - `PUT /api/reviews/{review}`
  - `DELETE /api/reviews/{review}`

See `laravel-src/routes/api.php` and controllers for details.

### Tests
Feature tests are recommended for:
- Role enforcement
- Visibility rules on reviewer identity
- Edit/delete constraints

### Notes
- We follow KISS and keep authorization logic inline in controllers for clarity.
- Reviewer identity is conditionally included by `ReviewResource` based on the authenticated user’s role.

Godspeed!


