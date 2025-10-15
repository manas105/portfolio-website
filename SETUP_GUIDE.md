# Portfolio Website - Complete Setup Guide

This guide will help you set up and run the complete portfolio website from scratch.

## Prerequisites Checklist

Before starting, ensure you have:

- [ ] PHP 8.2 or higher installed
- [ ] Composer installed
- [ ] Node.js 18+ installed
- [ ] npm or yarn installed
- [ ] SQLite extension enabled in PHP
- [ ] Git (optional, for version control)

## Step-by-Step Setup

### Part 1: Backend Setup (Laravel API)

1. **Navigate to backend directory**
   ```bash
   cd portfolio
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Create environment file**
   ```bash
   copy .env.example .env
   ```
   
   Or on Mac/Linux:
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Create SQLite database**
   
   The database file should already exist at `database/database.sqlite`. If not, create it:
   
   Windows:
   ```bash
   type nul > database\database.sqlite
   ```
   
   Mac/Linux:
   ```bash
   touch database/database.sqlite
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the database with sample data**
   ```bash
   php artisan db:seed
   ```

8. **Create storage link (for file uploads)**
   ```bash
   php artisan storage:link
   ```

9. **Start the Laravel development server**
   ```bash
   php artisan serve
   ```
   
   ✅ Backend should now be running at `http://localhost:8000`

### Part 2: Frontend Setup (React)

Open a **new terminal window** and:

1. **Navigate to frontend directory**
   ```bash
   cd portfolio-frontend
   ```

2. **Install Node dependencies**
   ```bash
   npm install
   ```
   
   Or with yarn:
   ```bash
   yarn install
   ```

3. **Create environment file**
   ```bash
   copy .env.example .env
   ```
   
   Or on Mac/Linux:
   ```bash
   cp .env.example .env
   ```

4. **Verify environment variables**
   
   Open `.env` and ensure it contains:
   ```
   VITE_API_BASE_URL=http://localhost:8000/api
   ```

5. **Start the development server**
   ```bash
   npm run dev
   ```
   
   Or with yarn:
   ```bash
   yarn dev
   ```
   
   ✅ Frontend should now be running at `http://localhost:5173`

### Part 3: Verification

1. **Open your browser** and navigate to `http://localhost:5173`

2. **Test the following pages:**
   - [ ] Home page loads with your name and animated text
   - [ ] About page displays skills (fetched from API)
   - [ ] Projects page shows sample projects
   - [ ] Contact page form is functional

3. **Test API endpoints directly:**
   - [ ] Visit `http://localhost:8000/api/projects` - should return JSON
   - [ ] Visit `http://localhost:8000/api/skills` - should return JSON

## Common Issues and Solutions

### Issue: "Class 'SQLite3' not found"

**Solution:** Enable SQLite extension in PHP

1. Find your `php.ini` file
2. Uncomment (remove `;` from) the line: `;extension=sqlite3`
3. Restart your terminal/command prompt
4. Try again

### Issue: "CORS policy" error in browser console

**Solution:** Verify CORS configuration

1. Check `portfolio/config/cors.php`
2. Ensure `http://localhost:5173` is in `allowed_origins`
3. Restart Laravel server: `php artisan serve`

### Issue: "Connection refused" when fetching data

**Solution:** Ensure backend is running

1. Check that `php artisan serve` is running in a terminal
2. Verify it's running on port 8000
3. Check `portfolio-frontend/.env` has correct API URL

### Issue: Skills/Projects not showing

**Solution:** Reseed the database

```bash
cd portfolio
php artisan migrate:fresh --seed
```

### Issue: Port already in use

**Solution:** Use different ports

**Backend:**
```bash
php artisan serve --port=8001
```
Then update frontend `.env`:
```
VITE_API_BASE_URL=http://localhost:8001/api
```

**Frontend:**
```bash
npm run dev -- --port 5174
```

## Email Configuration (Optional)

To enable contact form email notifications:

1. **For Development (Mailtrap):**
   
   Sign up at [mailtrap.io](https://mailtrap.io) and update `portfolio/.env`:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=sandbox.smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=your_mailtrap_username
   MAIL_PASSWORD=your_mailtrap_password
   MAIL_FROM_ADDRESS="noreply@portfolio.com"
   ```

2. **For Production:**
   
   Use a real SMTP service (Gmail, SendGrid, Mailgun, etc.)

## Customization Checklist

After setup, customize the following:

### Backend
- [ ] Update seeder data in `portfolio/database/seeders/DatabaseSeeder.php`
- [ ] Add your own projects and skills
- [ ] Configure email settings in `.env`

### Frontend
- [ ] Update name in `src/pages/Home.jsx`
- [ ] Update bio in `src/pages/About.jsx`
- [ ] Update contact details in `src/pages/Contact.jsx`
- [ ] Update social links in `src/components/Footer.jsx`
- [ ] Replace `src/assets/profilepic.jpg` with your photo

## Production Deployment

### Backend (Laravel)

**Recommended Hosts:**
- Laravel Forge
- DigitalOcean App Platform
- AWS Elastic Beanstalk
- Heroku

**Steps:**
1. Set environment to production in `.env`
2. Configure production database
3. Run migrations: `php artisan migrate --force`
4. Optimize: `php artisan optimize`
5. Set up web server (Nginx/Apache)

### Frontend (React)

**Recommended Hosts:**
- Vercel (recommended)
- Netlify
- GitHub Pages
- AWS S3 + CloudFront

**Steps:**
1. Update `VITE_API_BASE_URL` to production API URL
2. Build: `npm run build`
3. Deploy `dist/` folder

## Next Steps

1. ✅ Complete the setup following this guide
2. ✅ Test all functionality
3. ✅ Customize with your information
4. ✅ Add your own projects and skills
5. ✅ Deploy to production
6. ✅ Share your portfolio!

## Support

If you encounter any issues:

1. Check the main README files in each directory
2. Review Laravel logs: `portfolio/storage/logs/laravel.log`
3. Check browser console for frontend errors
4. Verify all prerequisites are installed

## Useful Commands

### Backend
```bash
php artisan migrate:fresh --seed  # Reset database
php artisan route:list             # List all routes
php artisan tinker                 # Interactive console
php artisan optimize:clear         # Clear all caches
```

### Frontend
```bash
npm run build      # Production build
npm run preview    # Preview production build
npm run lint       # Run ESLint
```

---

**Happy coding! 🚀**
