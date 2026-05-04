# IWL Backend Developer Technical Task
**Candidate:** Deji Oyewo

## Quick Start

### Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

API available at: `http://localhost:8000`

### Test the API

```bash
# Get device status
curl http://localhost:8000/api/v1/devices/1/status \
  -H "X-Tenant-ID: 1"

# Post telemetry webhook
curl -X POST http://localhost:8000/api/v1/devices/1/telemetry \
  -H "Content-Type: application/json" \
  -H "X-Tenant-ID: 1" \
  -d '{"battery_percentage":55,"battery_days_remaining":55,"sensor_lifespan_percentage":40,"sensor_days_remaining":40}'
```

### Run Tests

```bash
cd backend
php artisan test
```

### Frontend (React + Storybook)

```bash
cd frontend
npm install
npm run storybook
```

Storybook runs at: `http://localhost:6006`

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11, PHP 8.2 |
| Database | SQLite (dev), MySQL/PostgreSQL (prod) |
| ORM | Eloquent with Service Pattern |
| Testing | PHPUnit |
| Frontend | React + Vite + TailwindCSS |
| Component Docs | Storybook 8 |