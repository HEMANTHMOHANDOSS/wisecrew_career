# WiseCrew Careers - PHP Edition

A complete careers application platform built with PHP, featuring a glassmorphic design, job listings, internship programs, candidate applications, and admin management.

## Features

- **Responsive Design**: Beautiful glassmorphic UI with animations
- **Job Management**: Browse and apply for jobs with detailed filtering
- **Internship Programs**: Dedicated internship opportunities with custom application flows
- **Candidate Portal**: User registration, login, and application tracking
- **Admin Dashboard**: Manage job postings and review applications (Password: `admin123`)
- **Assessments**: Skills testing platform for candidates
- **Multi-step Forms**: Streamlined application process with progress tracking
- **Dark/Light Mode**: Theme switching with local storage persistence
- **Animations**: GSAP animations and CSS transitions for smooth interactions

## Tech Stack

- **Backend**: PHP 8.1+
- **Frontend**: HTML5, CSS3 (TailwindCSS via CDN), Vanilla JavaScript
- **Animations**: GSAP 3.12.2, CSS Animations
- **Icons**: Font Awesome 6.4.0, Lucide Icons
- **State**: PHP Sessions
- **Database**: Ready for Supabase PostgreSQL integration

## Project Structure

```
project/
├── index.php                 # Home page
├── pages/                    # Page templates
│   ├── jobs.php             # Job listings
│   ├── job-detail.php       # Job details
│   ├── internships.php      # Internship listings
│   ├── internship-detail.php # Internship details
│   ├── application.php      # Job application form
│   ├── internship-application.php # Internship application
│   ├── candidate-auth.php   # Login/Register
│   ├── candidate-dashboard.php # User dashboard
│   ├── assessments.php      # Skills tests
│   ├── culture.php          # Company culture page
│   └── admin.php            # Admin dashboard
├── api/                      # API endpoints
│   ├── get-jobs.php         # Fetch jobs
│   ├── auth-login.php       # User login
│   ├── auth-register.php    # User registration
│   ├── submit-application.php    # Job application submission
│   ├── submit-internship-application.php # Internship submission
│   ├── admin-login.php      # Admin login
│   └── admin-logout.php     # Admin logout
├── includes/                 # Shared templates
│   ├── header.php           # Navigation header
│   └── footer.php           # Footer
├── css/                      # Stylesheets
│   └── main.css             # Main styles with glass effects
├── js/                       # JavaScript
│   └── main.js              # App functionality
├── config/                   # Configuration
│   └── config.php           # App config and session setup
└── .htaccess                # URL rewriting rules
```

## Getting Started

### Prerequisites

- PHP 7.4 or higher
- Web server (Apache with mod_rewrite or similar)
- Modern web browser

### Installation

1. Navigate to project directory:
   ```bash
   cd project
   ```

2. Start a local PHP server:
   ```bash
   php -S localhost:8000
   ```

3. Open your browser and visit:
   ```
   http://localhost:8000
   ```

## Key Pages

### Public Pages
- **Home** (`/index.php`) - Landing page with company info
- **Jobs** (`/pages/jobs.php`) - Browse job listings with filters
- **Job Detail** (`/pages/job-detail.php?id=1`) - Detailed job information
- **Internships** (`/pages/internships.php`) - Internship programs
- **Culture** (`/pages/culture.php`) - Company culture and benefits

### Candidate Pages (Requires Login)
- **Candidate Portal** (`/pages/candidate-auth.php`) - Login/Register
  - Test email: `test@example.com` | Password: `password123`
- **Dashboard** (`/pages/candidate-dashboard.php`) - View applications and interviews
- **Apply for Job** (`/pages/application.php?job_id=1`) - Multi-step job application
- **Apply for Internship** (`/pages/internship-application.php?internship_id=1`) - Internship application
- **Assessments** (`/pages/assessments.php`) - Take skills tests

### Admin Pages
- **Admin Dashboard** (`/pages/admin.php`)
  - Admin Code: `admin123`

## Features in Detail

### Job Listings
- Filter by department, level, and location
- Dynamic job loading via AJAX
- Detailed job information with requirements and benefits
- Direct application submission

### Application Process
- Multi-step forms with progress tracking
- File uploads for resumes
- Custom assessment questions
- Review step before submission
- Validation and error handling

### Candidate Portal
- Secure login and registration
- View all applications and their status
- Track interview schedules
- Quick actions for browsing opportunities

### Admin Dashboard
- View all applications
- Manage job postings
- Track application statistics
- Interview scheduling interface

### Animations & Effects
- Fade-in animations on scroll
- Card hover effects with lift
- Smooth transitions
- Loading spinners
- Modal animations
- Theme transition effects

## Design Highlights

### Glassmorphism
The entire UI uses glassmorphic design with:
- Semi-transparent backgrounds with backdrop blur
- Subtle borders
- Smooth hover effects
- Responsive to light/dark modes

### Responsive Layout
- Mobile-first approach
- Grid and flexbox layouts
- Proper breakpoints for tablets and desktops
- Touch-friendly interactions

### Color Scheme
- Primary: Blue
- Secondary: Navy
- Accent: Sky
- Supported dark theme

## API Endpoints

### Job Management
- `POST /api/get-jobs.php` - Fetch jobs with filters

### Authentication
- `POST /api/auth-login.php` - User login
- `POST /api/auth-register.php` - User registration
- `GET /api/logout.php` - User logout

### Applications
- `POST /api/submit-application.php` - Submit job application
- `POST /api/submit-internship-application.php` - Submit internship application

### Admin
- `POST /api/admin-login.php` - Admin login
- `GET /api/admin-logout.php` - Admin logout

### Utilities
- `POST /api/theme.php` - Save theme preference

## Test Credentials

### Candidate Login
- **Email**: `test@example.com`
- **Password**: `password123`

### Admin Access
- **Code**: `admin123`

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Performance Features

- CSS minification via TailwindCSS CDN
- GSAP library for efficient animations
- Lazy loading of content
- Session-based state management
- Efficient AJAX calls with debouncing

## Next Steps - Database Integration

This application is ready to integrate with Supabase for:
- User management and authentication
- Job and application storage
- File uploads for resumes
- Real-time updates
- Backups and scalability

## Deployment

### Local Development
```bash
php -S localhost:8000
```

### Production Deployment
1. Upload files to web server
2. Ensure PHP 8.1+ is installed
3. Configure Apache with mod_rewrite enabled
4. Set appropriate file permissions
5. Use HTTPS in production
6. Update `BASE_URL` in `/config/config.php`

## License

Part of the WiseCrew platform.
