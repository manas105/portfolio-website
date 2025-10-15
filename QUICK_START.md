# Quick Start Guide

Get your portfolio website running in 5 minutes!

## Backend (Terminal 1)

```bash
cd portfolio
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

✅ Backend running at `http://localhost:8000`

## Frontend (Terminal 2)

```bash
cd portfolio-frontend
npm install
copy .env.example .env
npm run dev
```

✅ Frontend running at `http://localhost:5173`

## Open Browser

Navigate to: `http://localhost:5173`

---

**That's it!** Your portfolio is now running locally.

See [SETUP_GUIDE.md](SETUP_GUIDE.md) for detailed instructions and troubleshooting.
