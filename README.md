# LIVINGWORD CHRISTIAN FELLOWSHIP — Digital Ministry Platform

> **Until Men Become!**  
> A unified Laravel digital ministry platform combining a public-facing ministry website, invitation-only member portal, spiritual content management, Jitsi online meetings, community chat, attendance tracking, prayer requests, and double-entry giving/finance.

---

## Core Modules

1. **Public Ministry Website (`/`, `/about`, `/programs`, `/themes`, `/highlights`, `/leaders`, `/sermons`, `/gallery`, `/contact`)**
   - Configurable branding (logo, primary/accent colors, announcement bar, hero header, background & speaker cutout images, contact & service times) via **Admin → System Settings**.
   - Active Monthly Theme spotlight & archive, Weekly Spiritual Highlights, Upcoming Programs with registration, Public Leadership Directory, Sermon Library with inline audio playback, and Past Programs Photo Gallery with lightbox.

2. **Invitation-Only Authentication & Member Portal (`/dashboard`, `/portal/*`)**
   - Cryptographically random, hashed, 72-hour one-time activation links (`/activate/{token}`) plus self-service password reset (`/forgot-password`).
   - Member dashboard, profile photo & emergency contact management, in-portal Highlights, Programs registration, Sermon Library, Jitsi Online Meetings, Community Chat (general, department, and direct messages with live polling), Confidential Prayer Requests, QR Attendance Check-In, and Printable Official Giving Receipts.

3. **Administration & Leadership Console (`/admin/*`)**
   - **Members**: Directory search, CRUD, profile photo upload, CSV export, **Bulk CSV Import** with validation preview & duplicate detection, and one-click member invitations.
   - **Departments & Leadership**: Department CRUD, leader assignments, ordering, and public visibility toggles.
   - **Monthly Themes & Weekly Highlights**: Theme scheduling with automatic monthly activation (`php artisan themes:activate` scheduled daily at `00:05` `Africa/Accra`) and query-level fallback.
   - **Programs & Gallery**: Program CRUD, registration capacity enforcement, and **multiple/drag-and-drop photo uploads** (`photos[]`).
   - **Attendance**: Session management, manual check-in, and event-specific **QR code check-in**.
   - **Sermon Library**: CRUD with audio file upload (`mp3/wav/m4a/ogg`) and video URL support.
   - **Online Meetings**: Jitsi Meet integration (`MeetingProviderInterface` / `JitsiMeetingProvider`) with role/department/invitation access control.
   - **Prayer Requests**: Confidential inbox and status workflow.
   - **Giving & Finance**: `GHS` amounts stored in minor units (pesewas), dual-control approval, balanced double-entry journal entries, and printable official receipts.
   - **System Settings & Audit Logs**: Full UI/branding configurability and tamper-evident audit trail.

---

## Technology Stack

- **Backend**: Laravel 12, PHP 8.2+
- **Database**: MySQL 8.0+ (SQLite `:memory:` for PHPUnit)
- **Permissions**: Spatie Laravel Permission (`spatie/laravel-permission`)
- **Frontend**: Blade, Tailwind CSS v4, Vite, Montserrat & Lora typography
- **Online Meetings**: Jitsi Meet (modular `MeetingProviderInterface`)
- **Timezone & Currency**: `Africa/Accra`, `GHS` (pesewas)

---

## Local Setup (XAMPP / Windows or Linux)

1. **Clone & Install Dependencies**
   ```bash
   git clone https://github.com/Legendbwoy/LIVINGWORD.git livingword-ministry
   cd livingword-ministry
   composer install
   npm install
   ```

2. **Environment & Database**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Configure MySQL in `.env`:
   ```env
   APP_TIMEZONE=Africa/Accra
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=livingword_ministry
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Migrate, Seed & Link Storage**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```

4. **Scheduler (Monthly Theme Auto-Activation)**
   Run Laravel's scheduler via cron (`* * * * * php artisan schedule:run`), or trigger manually:
   ```bash
   php artisan themes:activate
   ```

---

## Seeded Demo Accounts

| Role | Email | Password |
| :--- | :--- | :--- |
| Super Administrator | `admin@livingword.org` | `Password123!` |
| Member | `grace.owusu@livingword.org` | `Password123!` |

---

## Running Automated Tests

```bash
php artisan test
```

Test suites cover public routes, RBAC & portal isolation, invitation activation, CSV duplicate detection & commit, `themes:activate`, program capacity, Jitsi & chat authorization, double-entry finance, CRUD operations, system settings, QR check-in, live chat polling, printable receipts, and file uploads.
