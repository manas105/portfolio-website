# Portfolio Website - Backend API

A RESTful API built with Laravel 11 to power a modern portfolio website. This backend provides endpoints for managing projects, skills, and contact form submissions.

## Features

- **Projects Management**: CRUD operations for portfolio projects
- **Skills Management**: Organize skills by categories with proficiency levels
- **Contact Form**: Handle contact messages with email notifications
- **API Resources**: Clean JSON responses with Laravel API Resources
- **CORS Support**: Configured for frontend integration
- **Database**: SQLite for easy setup and portability
- **Soft Deletes**: Data preservation with soft delete functionality
- **Validation**: Request validation for data integrity
- **Email Notifications**: Automated email alerts for contact form submissions

## Tech Stack

- **Laravel 11** - PHP framework
- **SQLite** - Database
- **Laravel Sanctum** - API authentication (ready for future use)
- **Laravel Mail** - Email notifications

## Prerequisites

- PHP 8.2 or higher
- Composer
- SQLite extension enabled

## Installation

1. **Clone the repository** (if not already done)
   ```bash
   git clone <repository-url>
   cd portfolio
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   
   The project uses SQLite by default. The database file will be created automatically at `database/database.sqlite`.
   
   If you prefer MySQL/PostgreSQL, update the `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portfolio
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed the database** (optional - adds sample data)
   ```bash
   php artisan db:seed
   ```

7. **Configure mail** (optional - for contact form emails)
   
   Update `.env` with your mail settings:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=your_username
   MAIL_PASSWORD=your_password
   MAIL_FROM_ADDRESS="noreply@portfolio.com"
   MAIL_FROM_NAME="${APP_NAME}"
   ```

## Running the Application

Start the development server:

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Endpoints

### Projects

- **GET** `/api/projects` - Get all visible projects
- **GET** `/api/projects/{id}` - Get a specific project

### Skills

- **GET** `/api/skills` - Get all skills grouped by category

### Contact

- **POST** `/api/contact` - Submit a contact message
  
  **Request Body:**
  ```json
  {
    "name": "John Doe",
    "email": "john@example.com",
    "subject": "Project Inquiry",
    "message": "I would like to discuss..."
  }
  ```

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── API/
│   │       ├── ContactController.php
│   │       ├── ProjectController.php
│   │       └── SkillController.php
│   ├── Requests/
│   │   └── StoreContactMessageRequest.php
│   └── Resources/
│       ├── ProjectResource.php
│       └── SkillResource.php
├── Mail/
│   └── ContactFormSubmitted.php
└── Models/
    ├── ContactMessage.php
    ├── Project.php
    └── Skill.php

database/
├── migrations/
│   ├── 2025_07_28_194621_create_skills_table.php
│   ├── 2025_07_28_194905_create_projects_table.php
│   ├── 2025_07_28_204241_create_contact_messages_table.php
│   └── 2025_10_07_130259_add_is_visible_to_projects_table.php
└── seeders/
    └── DatabaseSeeder.php
```

## Database Schema

### Projects Table
- `id`, `title`, `description`, `image`, `demo_url`, `github_url`
- `technologies` (JSON), `is_featured`, `is_visible`, `sort_order`
- `created_at`, `updated_at`, `deleted_at`

### Skills Table
- `id`, `name`, `category`, `proficiency`, `sort_order`
- `icon`, `color`, `is_visible`
- `created_at`, `updated_at`, `deleted_at`

### Contact Messages Table
- `id`, `name`, `email`, `subject`, `message`
- `ip_address`, `user_agent`, `read_at`
- `created_at`, `updated_at`, `deleted_at`

## CORS Configuration

CORS is configured in `config/cors.php` to allow requests from:
- `http://localhost:5173` (Vite default)
- `http://localhost:3000` (React/Next.js default)
- `http://127.0.0.1:5173`
- `http://127.0.0.1:3000`

Update this configuration for production deployment.

## Email Configuration

The contact form sends email notifications using Laravel Mail. Configure your mail driver in `.env`:

- **Development**: Use Mailtrap or log driver
- **Production**: Use SMTP, Mailgun, SendGrid, or SES

## Testing

Run the test suite:

```bash
php artisan test
```

## Deployment

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Run `composer install --optimize-autoloader --no-dev`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Configure your web server (Apache/Nginx)
7. Set proper file permissions for `storage/` and `bootstrap/cache/`

## Troubleshooting

### Storage Link Issues

If images aren't displaying:
```bash
php artisan storage:link
```

### Permission Errors

Set proper permissions:
```bash
chmod -R 775 storage bootstrap/cache
```

### Database Issues

Reset and reseed the database:
```bash
php artisan migrate:fresh --seed
```

## License

MIT License - feel free to use this project for your own portfolio!

## Author

**Manas Seal**
- Email: manashseal115@gmail.com
- GitHub: [manas105](https://github.com/manas105)
- LinkedIn: [Manas Seal](https://linkedin.com/in/manash-seal-3b1a25207)
