# ANVNA Care

Full-stack PHP & MySQL healthcare e-commerce and QA automation platform (Medicines, Health Store, Doctor Consultations, Lab Tests, Bug Reporting, and Admin Portal).

## Local Development (Docker)

1. Copy `.env.example` to `.env` if running outside Docker, or use Docker Compose directly:
   ```bash
   docker compose up --build
   ```
2. Open `http://localhost:8080` in your browser.
   - MySQL 8.0 is automatically seeded from `database/dummy_data.sql`.

## Environment Variables

Configure via `.env` (gitignored) or server environment variables:

```ini
APP_ENV=production
APP_DEBUG=false
APP_SECRET=<64-char-hex-secret>

DB_HOST=mysql-anvnacare.alwaysdata.net
DB_PORT=3306
DB_NAME=anvnacare_db
DB_USER=anvnacare_usr
DB_PASS=<database-password>
```

## Deployment

Pushing to `main` triggers `.github/workflows/deploy.yml`:
1. **PHP Syntax Check** (`php -l` across all `.php` files on PHP 8.2)
2. **FTPS Deploy** to alwaysData (`/public/`), preserving server-side `.env` files.
