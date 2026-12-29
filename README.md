# 🌅 Golden Aura Lakeside Retreat

A luxury resort booking and customer management web application built with PHP, MySQL, and Python.

## ✨ Features
- **Modern Luxury Design:** Responsive, elegant interface for browsing rooms and suites.
- **Online Room Reservation:** Real-time booking flow with pricing and availability calculations.
- **Guest Portal:** Customer account area to view upcoming stays and booking history.
- **Admin Dashboard:** Manage rooms, check-ins, reservations, and inventory.
- **Database Support:** MySQL integration (`golden_aura_db`).

## 🚀 Getting Started

### Prerequisites
- PHP 7.4+ (or XAMPP)
- MySQL / MariaDB (via XAMPP or standalone)

### Running Locally
1. Clone or download the repository.
2. Start MySQL via XAMPP control panel.
3. Import `database/schema.sql` (or run `setup_db.php` in browser).
4. Run `run_php_server.bat` or start PHP server:
   ```bash
   php -S localhost:8000
   ```
5. Open your browser and navigate to `http://localhost:8000/`.

The local PHP server uses file sessions by default. Override `SESSION_DRIVER=mysql` to exercise shared MySQL-backed sessions locally; the database must then include the `sessions` table.

## Deploying to Vercel

Vercel does not provide an official PHP runtime. This repository uses Vercel's Container runtime (currently in Beta) with FrankenPHP, configured by the root `Dockerfile` and `Caddyfile`.

The app requires an externally reachable MySQL database; a Vercel deployment cannot connect to your local XAMPP instance, and container files are not durable storage. Configure these environment variables in the Vercel project:

| Variable | Purpose |
| --- | --- |
| `DB_HOST` | MySQL server hostname |
| `DB_PORT` | MySQL server port (usually `3306`) |
| `DB_NAME` | Application database name |
| `DB_USER` | MySQL username |
| `DB_PASSWORD` | MySQL password |
| `SESSION_DRIVER` | Set to `mysql` for durable guest sessions |

Use the same MySQL database for app records and session storage. For a new empty database, initialize it with `database/schema.sql`. That file drops and recreates the app tables, so do not rerun it against a database containing bookings you need to keep; for an existing database, apply `database/migrations/001_create_sessions.sql` instead. Create the session table with a database account that has schema privileges; the app account needs `SELECT`, `INSERT`, `UPDATE`, and `DELETE` access to it.

Connect the repository to Vercel and select the **Container** framework preset if Vercel does not select it automatically. Set the environment variables for every environment you deploy (Production, Preview, and Development as applicable), then redeploy. The database provider must permit connections from Vercel and work with PHP PDO's MySQL settings; provider-specific TLS or network proxy configuration is not included here.

You can build the container locally with Docker:

```bash
docker build -t golden-aura .
```

The Docker image intentionally excludes local database files, setup scripts, test scripts, and the unused Python backend.

---
*Created for Golden Aura Lakeside Retreat.*
