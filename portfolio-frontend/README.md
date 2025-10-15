# Portfolio Website - Frontend

A modern, responsive portfolio website built with React, Vite, and Tailwind CSS. This frontend application connects to a Laravel backend API to display projects, skills, and handle contact form submissions.

## Features

- **Home Page**: Animated introduction with profile picture
- **About Page**: Dynamic skills display fetched from API, organized by categories
- **Projects Page**: Showcase of projects with filtering and detailed views
- **Contact Page**: Functional contact form with email notifications
- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Smooth Animations**: Framer Motion for engaging user experience
- **Modern UI**: Clean and professional design

## Tech Stack

- **React 19** - UI library
- **Vite** - Build tool and dev server
- **Tailwind CSS 4** - Utility-first CSS framework
- **Framer Motion** - Animation library
- **React Router DOM** - Client-side routing
- **Lucide React** - Icon library
- **React Hot Toast** - Toast notifications

## Prerequisites

- Node.js (v18 or higher)
- npm or yarn
- Backend API running (see `../portfolio` directory)

## Installation

1. **Clone the repository** (if not already done)
   ```bash
   git clone <repository-url>
   cd portfolio-frontend
   ```

2. **Install dependencies**
   ```bash
   npm install
   ```

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   ```
   
   Edit `.env` and set your API URL:
   ```
   VITE_API_BASE_URL=http://localhost:8000/api
   ```

## Development

Start the development server:

```bash
npm run dev
```

The application will be available at `http://localhost:5173`

## Build for Production

Create an optimized production build:

```bash
npm run build
```

Preview the production build:

```bash
npm run preview
```

## Project Structure

```
src/
├── assets/          # Images and static files
├── components/      # Reusable components
│   ├── Navbar.jsx
│   └── Footer.jsx
├── config/          # Configuration files
│   └── api.js       # API endpoints configuration
├── pages/           # Page components
│   ├── Home.jsx
│   ├── About.jsx
│   ├── Projects.jsx
│   └── Contact.jsx
├── App.jsx          # Main app component with routing
├── main.jsx         # Application entry point
└── index.css        # Global styles
```

## API Integration

The frontend communicates with the Laravel backend API for:

- **GET /api/projects** - Fetch all visible projects
- **GET /api/skills** - Fetch all skills grouped by category
- **POST /api/contact** - Submit contact form messages

API configuration is centralized in `src/config/api.js` for easy maintenance.

## Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `VITE_API_BASE_URL` | Backend API base URL | `http://localhost:8000/api` |

## Customization

### Update Personal Information

1. **Home Page**: Edit `src/pages/Home.jsx` to update name and taglines
2. **About Page**: Edit `src/pages/About.jsx` to update bio
3. **Contact Page**: Edit `src/pages/Contact.jsx` to update contact details
4. **Footer**: Edit `src/components/Footer.jsx` to update social links

### Update Profile Picture

Replace `src/assets/profilepic.jpg` with your own image.

## Troubleshooting

### CORS Issues

If you encounter CORS errors, ensure the backend CORS configuration includes your frontend URL:
- Check `../portfolio/config/cors.php`
- Add your frontend URL to `allowed_origins`

### API Connection Failed

- Verify the backend server is running on the correct port
- Check the `VITE_API_BASE_URL` in your `.env` file
- Ensure the backend database is migrated and seeded

## License

MIT License - feel free to use this project for your own portfolio!

## Author

**Manas Seal**
- Email: manashseal115@gmail.com
- GitHub: [manas105](https://github.com/manas105)
- LinkedIn: [Manas Seal](https://linkedin.com/in/manash-seal-3b1a25207)
