# Infinity Bliss Events

This repository contains the source code for the Infinity Bliss event management website. It features a modern frontend and a robust backend built with Node.js, Express, and MySQL.

The project is split into two main directories:
- `frontend/`: Contains all static assets (HTML, CSS, JavaScript) for the user interface, including customer and admin dashboards.
- `backend/`: A REST API powered by Node.js and Express to handle data, bookings, and user authentication with a MySQL database.

## Local Development Setup

### Prerequisites
- Node.js (v18 or later)
- MySQL
- A code editor like VS Code

### 1. Database Setup

Create a MySQL database (e.g., `infinity_bliss_events`) and execute the table creation script located at `backend/schema.sql`.

### 2. Configure Environment

In the `backend/` directory, create a `.env` file. Copy the example below and replace the placeholder values with your local MySQL credentials.

```env
# Database Configuration
DB_HOST=127.0.0.1
DB_PORT=3306
DB_USER=root
DB_PASS=your_secret_mysql_password
DB_NAME=infinity_bliss_events

# Session Secret
SESSION_SECRET=a_long_random_string_for_securing_sessions
```

3. Install backend dependencies and run:

```bash
cd backend
npm install
npm run dev
```

4. Open `http://localhost:3000` to view the frontend (server serves `frontend/`).

Deploy notes:
- Deploy `frontend/` to Vercel (static) and `backend/` to Render (Web Service).
- On Render, set environment variables from above. After deploy, set `LIVE_URL` in frontend to your Render URL.
# Infinity Bliss Events — README

Overview
- Infinity Bliss Events is a small-event management website (frontend + PHP/MySQL backend). It supports two user roles: `admin` and `customer`.

Quick setup (local using PHP built-in server and MySQL)

1. Configure database credentials
- Edit `db.php` and set your MySQL `host`, `dbname`, `user`, and `pass`.

2. Import database schema
```bash
mysql -u root -p < schema.sql
```

3. (Optional) create seed admin
```bash
php seed_admin.php
```

4. Start local PHP server (from project root)
```bash
php -S localhost:8000
```

5. Open pages in browser
- Home: http://localhost:8000/index.html
- Register: http://localhost:8000/register.html
- Login: http://localhost:8000/login.html
- Admin dashboard: http://localhost:8000/admin-dashboard.html
- Customer dashboard: http://localhost:8000/customer-dashboard.html

Notes
- Update `db.php` before running. Endpoints return JSON and rely on PHP sessions for auth. Use the seeded admin account or register to create a customer account.
- For production, use Apache / Nginx + PHP-FPM and secure DB credentials outside webroot.

## API Versioning and Migration

This repository exposes two API versions to preserve backward compatibility:

- `/api/...` — original endpoints (kept for existing users)
- `/api/v2/...` — new endpoints with extended features (safe to migrate to)

Examples:
- Old booking create: `POST /api/booking`
- New booking create with extras: `POST /api/v2/booking` (supports `preferences`, validates `eventType` and `eventDate`, returns `createdAt`)

Migration strategy:
1. Keep the old endpoints running while you roll out clients using `/api/v2`.
2. Add logging or feature flags in the backend to monitor v2 usage.
3. When all clients have migrated, deprecate `/api` endpoints with a grace period (notify clients and update README).
