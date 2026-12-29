# Online Entrance Examination System

A PHP 8.2 web application for conducting online multiple-choice entrance examinations with a student portal and an admin management panel, backed by **Cloudflare D1 (SQLite)** over REST API and ready for **Render (Docker)** deployment.

## Features

- **Student Portal**
  - User registration & login (`password_hash` bcrypt + `password_verify`)
  - Profile management & past exam attempt history
  - Interactive multiple-choice exam runner with duplicate-submission protection
  - Instant score calculation, percentage summary, and answer key review
- **Admin Panel (`/admin/`)**
  - Role-verified admin authentication with CSRF-protected actions
  - Live dashboard stats (users, questions, exam attempts, recent submissions)
  - User management (search, enable, disable, remove)
  - Question bank management (atomic question + 4 choices creation, listing, removal)
- **Cloudflare D1 Integration & Security**
  - `includes/D1Client.php` with parameterized `?` bindings, atomic `batch()`, cURL primary + TLS stream fallback, and `ping()`
  - `includes/env.php` supporting `.env` without overwriting Render environment variables (`CF_*` and `CLOUDFLARE_*`)
  - `includes/security.php` with CSRF tokens, `htmlspecialchars` output escaping, strict route allowlisting, and proxy-aware `HttpOnly` / `SameSite=Lax` / `Secure` session cookies
  - `/health.php` JSON health endpoint verifying D1 connectivity

## Project Structure

- `includes/` — Environment loader, Cloudflare D1 REST client, security helpers
- `classes/` — `Admin`, `User`, `Exam`, `Process` domain classes
- `lib/` — `Database` (D1 wrapper) and `Session`
- `admin/` — Admin panel pages, styles, and banner assets
- `inc/` — Shared student layout bootstrap, header, and footer
- `schema.sql` — SQLite/D1 schema and seed data
- `Dockerfile`, `.dockerignore`, `render.yaml`, `.htaccess` — Production deployment config

## Seeded Accounts (Demo)

| Role | Login Identifier | Password | Status |
| :--- | :--- | :--- | :--- |
| **Admin** | Username: `admin` | `Admin@123` | Active |
| **Student** | Email: `noyon@gmail.com` | `Student@123` | Active |
| **Student (Disabled Demo)** | Email: `nayem@gmail.com` | `Student@123` | Disabled (`status = 1`) |

> Change these default credentials immediately in production.

## Local Setup

1. Copy `.env.example` to `.env` and fill in your Cloudflare credentials:
   - `CF_ACCOUNT_ID`
   - `CF_API_TOKEN`
   - `CF_D1_DATABASE_ID`
2. Apply `schema.sql` to your Cloudflare D1 database (via Cloudflare Dashboard, `wrangler d1 execute`, or `D1Client`).
3. Start the local PHP server:
   ```bash
   php -S 127.0.0.1:8000
   ```
4. Visit `http://127.0.0.1:8000/` and `http://127.0.0.1:8000/health.php`.

## Deploying on Render (Docker)

1. Push this repository to GitHub.
2. In Render, click **New + -> Web Service** (or **Blueprint** using `render.yaml`).
3. Connect the GitHub repository and ensure **Runtime** is **Docker**.
4. In **Environment -> Add from .env** (or manual env vars), set:
   - `CF_ACCOUNT_ID`
   - `CF_API_TOKEN`
   - `CF_D1_DATABASE_ID`
   - `APP_ENV=production`
5. Keep Health Check Path set to `/health.php` and deploy.
