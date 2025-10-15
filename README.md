# Portfolio Website

A full-stack portfolio website with a Laravel backend API and React frontend. This project showcases projects, skills, and provides a contact form for potential clients and collaborators.

## Project Structure

```
portfolio-website/
├── portfolio/              # Laravel Backend API
│   ├── app/
│   ├── database/
│   ├── routes/
│   └── ...
└── portfolio-frontend/     # React Frontend
    ├── src/
    ├── public/
    └── ...
```

## Features

### Backend (Laravel)
- RESTful API with clean architecture
- Projects and Skills management
- Contact form with email notifications
- SQLite database for easy setup
- CORS configured for frontend integration
- API Resources for consistent JSON responses
- Soft deletes for data preservation

### Frontend (React)
- Modern, responsive design with Tailwind CSS
- Smooth animations with Framer Motion
- Dynamic content fetched from API
- Contact form with validation
- Mobile-first approach
- Fast development with Vite

## Quick Start

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- npm or yarn

### Backend Setup

```bash
cd portfolio
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Backend will run at `http://localhost:8000`

### Frontend Setup

```bash
cd portfolio-frontend
npm install
cp .env.example .env
npm run dev
```

Frontend will run at `http://localhost:5173`

## Documentation

- **Backend Documentation**: See [portfolio/README.md](portfolio/README.md)
- **Frontend Documentation**: See [portfolio-frontend/README.md](portfolio-frontend/README.md)

## Tech Stack

### Backend
- Laravel 11
- PHP 8.2+
- SQLite
- Laravel Sanctum
- Laravel Mail

### Frontend
- React 19
- Vite
- Tailwind CSS 4
- Framer Motion
- React Router DOM
- Lucide React

## API Endpoints

- `GET /api/projects` - Fetch all projects
- `GET /api/projects/{id}` - Fetch single project
- `GET /api/skills` - Fetch all skills grouped by category
- `POST /api/contact` - Submit contact form

## Development Workflow

1. Start the backend server: `cd portfolio && php artisan serve`
2. Start the frontend dev server: `cd portfolio-frontend && npm run dev`
3. Access the application at `http://localhost:5173`
4. Backend API available at `http://localhost:8000/api`

## Customization

### Update Personal Information

**Backend:**
- Edit database seeders in `portfolio/database/seeders/DatabaseSeeder.php`
- Add your own projects and skills

**Frontend:**
- Update `src/pages/Home.jsx` for name and introduction
- Update `src/pages/About.jsx` for bio
- Update `src/pages/Contact.jsx` for contact details
- Update `src/components/Footer.jsx` for social links
- Replace `src/assets/profilepic.jpg` with your photo

### Email Configuration

Configure email in `portfolio/.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS="noreply@yoursite.com"
```

## Deployment

### Backend Deployment
1. Choose a hosting provider (Laravel Forge, DigitalOcean, AWS, etc.)
2. Set environment variables
3. Run migrations: `php artisan migrate --force`
4. Optimize: `php artisan optimize`
5. Configure web server (Nginx/Apache)

### Frontend Deployment
1. Update `VITE_API_BASE_URL` in `.env` to production API URL
2. Build: `npm run build`
3. Deploy `dist/` folder to hosting (Vercel, Netlify, etc.)

## Troubleshooting

### CORS Issues
- Ensure frontend URL is in `portfolio/config/cors.php`
- Check that CORS middleware is applied

### API Connection Failed
- Verify backend is running
- Check `VITE_API_BASE_URL` in frontend `.env`
- Ensure database is migrated and seeded

### Images Not Loading
- Run `php artisan storage:link` in backend
- Check file permissions on `storage/` directory

## License

MIT License - feel free to use this project for your own portfolio!

## Author

**Manas Seal**
- Email: manashseal115@gmail.com
- GitHub: [manas105](https://github.com/manas105)
- LinkedIn: [Manas Seal](https://linkedin.com/in/manash-seal-3b1a25207)

## Contributing

Contributions, issues, and feature requests are welcome! Feel free to check the issues page.

## Support

If you find this project helpful, please give it a ⭐️!
