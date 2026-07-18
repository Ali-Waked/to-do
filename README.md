<p align="center">
    <a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a>
</p>

<p align="center">
    <a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
    <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
    <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
    <a href="https://www.php.net/releases/"><img src="https://img.shields.io/badge/php-8.3+-8892BF" alt="PHP Version"></a>
    <a href="https://vuejs.org/"><img src="https://img.shields.io/badge/vue-3.5-42b883" alt="Vue.js Version"></a>
    <a href="https://inertiajs.com/"><img src="https://img.shields.io/badge/Inertia.js-v3-9552e3" alt="Inertia.js Version"></a>
</p>

# TaskFlow

**AI-powered task management and agile project planning platform.**

TaskFlow is a full-stack web application that helps individuals and teams organize work through task management, agile sprint planning, and AI-assisted project breakdowns. Describe your project idea in plain language, and TaskFlow generates structured epics, user stories, product backlogs, and sprint plans using the Groq API (LLaMA 3.3 70B).

Built with Laravel 13, Vue 3, Inertia.js, and Tailwind CSS 4.

---

## Table of Contents

- [Features](#features)
- [Screenshots](#screenshots)
- [Tech Stack](#tech-stack)
- [Architecture](#architecture)
- [Folder Structure](#folder-structure)
- [Installation](#installation)
- [Environment Variables](#environment-variables)
- [Usage](#usage)
- [API](#api)
- [AI Features](#ai-features)
- [Database](#database)
- [Development](#development)
- [Testing](#testing)
- [Deployment](#deployment)
- [Security](#security)
- [Performance](#performance)
- [Roadmap](#roadmap)
- [Contributing](#contributing)
- [License](#license)
- [Author](#author)

---

## Features

### Authentication & Security

- User registration and login (Laravel Fortify)
- Email verification
- Two-factor authentication (TOTP)
- Passkey authentication (WebAuthn)
- Password reset flow
- Profile and password management

### Task Management

- Create, edit, and delete tasks with titles, descriptions, and due dates
- Priority levels: low, medium, high
- Status workflow: todo → in progress → completed
- Subtasks with automatic parent status sync
- Category assignment with custom colors and icons
- Search and filter by status
- Paginated task list

### Categories

- Full CRUD with custom colors (7 palette options) and icons (8 Material Symbols)
- Task count and completion progress per category
- User-scoped visibility

### Teams

- Create and manage teams
- Add and remove members
- Role-based access: Owner, Admin, Developer, Designer, Tester, Viewer
- Team invitation emails

### Projects

- Create projects within teams
- Add project members with roles: Product Owner, Developer, Designer, Tester, Scrum Master
- Project statuses: Planning, Active, Completed, Archived

### Agile Sprint Planning

- **Epics**: Group related user stories into major feature areas
- **User Stories**: Describe requirements with acceptance criteria and story points
- **Product Backlog**: Prioritized list of work items
- **Sprints**: Time-boxed iterations with goals and date ranges
- **Kanban Board**: Visualize and manage backlog items across sprints

### AI Task Generator

- Describe a project idea in natural language
- AI generates structured task breakdowns with categories, priorities, and subtasks
- Auto-creates categories when saving generated tasks

### AI Backlog Generator

- Generate complete agile backlogs from a project description
- Produces epics, user stories, product backlog items, and sprint plans
- Save directly to an existing project or create a new project from scratch

### Dashboard

- Task statistics: total, completed, pending, overdue
- Completion rate with animated progress bar
- Recent tasks list
- Category overview with task counts

### Testimonials

- User-submitted testimonials with ratings
- Featured testimonial display on the landing page

### Notifications & Email

- In-app notifications for task assignments and team membership
- Transactional emails: welcome, team invitation, task assigned, task completed, password changed

### Landing Page

- Public homepage with platform statistics and featured testimonials

### Dark Mode

- Theme toggle with persistent preference via composable

---

## Screenshots

| Dashboard | Tasks | Project Board | AI Generator |
|-----------|-------|---------------|--------------|
| ![Dashboard](docs/screenshots/dashboard.png) | ![Tasks](docs/screenshots/tasks.png) | ![Project Board](docs/screenshots/project.png) | ![AI Generator](docs/screenshots/ai-generator.png) |

> **Note**: Add screenshots to `docs/screenshots/` to display them here.

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | Laravel 13, PHP 8.3+ |
| **Frontend** | Vue 3.5, Inertia.js v3, Tailwind CSS 4 |
| **Build Tool** | Vite 8, laravel-vite-plugin |
| **Routing** | Ziggy (Vue routes from Laravel) |
| **Database** | SQLite (default), MySQL 8.4 (Docker) |
| **Cache / Queue / Session** | Database driver (default), Redis (Docker) |
| **Authentication** | Laravel Fortify (email/password, 2FA, passkeys) |
| **AI Provider** | Groq API (LLaMA 3.3 70B Versatile) |
| **Search** | Meilisearch (Docker) |
| **Email** | Mailpit (Docker dev), configurable mailer |
| **Testing** | PHPUnit 12, Laravel Pint |
| **Dev Tools** | Laravel Pail, Laravel Sail, Laravel Boost |
| **Containerization** | Docker Compose (Sail) |
| **Icons** | Material Symbols |

---

## Architecture

### Backend

- **Controllers** handle HTTP requests and delegate to services/models
- **Form Requests** encapsulate validation logic (16 request classes)
- **Eloquent Models** define relationships and business logic (16 models)
- **Enums** provide typed constants for statuses, priorities, roles, colors, and icons (10 enums)
- **Observers** react to model lifecycle events (4 observers)
- **Services** encapsulate reusable business logic:
  - `Ai\GroqService` — Groq API HTTP client with error handling
  - `Ai\TaskPlannerService` — AI prompt engineering and response parsing
  - `TaskStatusService` — Automatic parent task status calculation from subtasks
  - `EmailService` — Transactional email dispatch
- **Scopes** filter queries globally (CategoryScope, TestimonialScope)

### Frontend

- **Inertia.js** bridges Laravel routes to Vue 3 page components
- **Vue 3 Composition API** with `<script setup>` syntax
- **Pages** organized by domain: Tasks, Teams, Projects, Categories, Ai, Auth, Testimonials
- **Components** for reusable UI: modals, buttons, inputs, badges, pagination, dark mode toggle
- **Layouts**: Authenticated (app shell), AuthLayout (login/register), Guest (landing)
- **Composables**: `useDarkMode` for theme persistence

### API Design

- RESTful JSON endpoints under `/api` prefix
- Web and auth middleware applied to all API routes
- Rate limited to 30 requests per minute per user
- Consistent `{ success, data, message }` response format

### State Management

- Server-driven via Inertia.js props (no client-side store)
- Flash messages for operation feedback
- Form state managed with `useForm` from Inertia

---

## Folder Structure

```
to-do/
├── app/
│   ├── Actions/Fortify/          # Fortify action overrides
│   ├── Enums/                    # Typed enums (10 files)
│   ├── Http/
│   │   ├── Controllers/          # Web + API controllers
│   │   ├── Middleware/            # HandleInertiaRequests
│   │   ├── Requests/             # Form request validation (16 files)
│   │   └── Resources/            # API resources
│   ├── Mail/                     # Mailable classes (5 files)
│   ├── Models/                   # Eloquent models (16 files)
│   │   └── Scopes/               # Global query scopes
│   ├── Notifications/            # Database notifications
│   ├── Observers/                # Model observers (4 files)
│   ├── Providers/                # Service providers
│   ├── Services/                 # Business logic services
│   │   └── Ai/                   # AI integration services
│   └── View/                     # View components
├── config/
│   ├── ai.php                    # Groq API configuration
│   └── ...                       # Laravel config files
├── database/
│   ├── factories/                # Model factories
│   ├── migrations/               # Database migrations (21 files)
│   └── seeders/                  # Database seeders (16 files)
├── public/
├── resources/
│   ├── css/                      # Tailwind CSS entry
│   └── js/
│       ├── Components/           # Reusable Vue components (23 files)
│       ├── Composables/          # Vue composables
│       ├── Layouts/              # Page layouts (3 files)
│       └── Pages/                # Inertia page components
│           ├── Ai/               # AI generator & backlog pages
│           ├── Auth/             # Login, register, verify
│           ├── Categories/       # Category CRUD pages
│           ├── Projects/         # Project list, create, board
│           ├── Tasks/            # Task CRUD pages
│           ├── Teams/            # Team list, create, details
│           └── Testimonials/     # Testimonial CRUD pages
├── routes/
│   ├── api.php                   # API routes
│   ├── web.php                   # Web routes
│   └── console.php               # Console commands
├── tests/
│   ├── Feature/                  # Feature tests
│   └── Unit/                     # Unit tests
├── compose.yaml                  # Docker Compose (Sail)
├── vite.config.js                # Vite configuration
└── composer.json
```

---

## Installation

### Prerequisites

- PHP 8.3+
- Composer
- Node.js 18+ and npm
- SQLite (default) or MySQL 8.4

### Quick Setup

```bash
# Clone the repository
git clone <repository-url>
cd to-do

# Install dependencies
composer install
npm install

# Configure environment
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations and seeders
php artisan migrate --seed

# Build frontend assets
npm run build

# Start the development server
php artisan serve
```

### Docker Setup (Laravel Sail)

```bash
# Start all services (app, MySQL, Redis, Meilisearch, Mailpit, Selenium)
./vendor/bin/sail up -d

# Run migrations
./vendor/bin/sail artisan migrate --seed

# Install Node dependencies and build
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

### Full Dev Mode

```bash
# Run all dev services concurrently (server, queue, logs, vite)
composer dev
```

---

## Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `APP_NAME` | Application name | `TaskFlow` |
| `APP_ENV` | Environment | `local` |
| `APP_KEY` | Encryption key | (generate with `php artisan key:generate`) |
| `APP_DEBUG` | Debug mode | `true` |
| `APP_URL` | Application URL | `http://localhost` |
| `DB_CONNECTION` | Database driver | `sqlite` |
| `DB_HOST` | Database host | `127.0.0.1` |
| `DB_PORT` | Database port | `3306` |
| `DB_DATABASE` | Database name | `laravel` |
| `DB_USERNAME` | Database user | `root` |
| `DB_PASSWORD` | Database password | (empty) |
| `SESSION_DRIVER` | Session driver | `database` |
| `QUEUE_CONNECTION` | Queue driver | `database` |
| `CACHE_STORE` | Cache store | `database` |
| `GROQ_API_KEY` | Groq API key for AI features | (required for AI) |
| `GROQ_MODEL` | Groq model identifier | `llama-3.3-70b-versatile` |
| `MAIL_MAILER` | Mail transport | `log` |

> **Note**: Set `GROQ_API_KEY` in your `.env` file to enable AI task and backlog generation. Obtain a key from [console.groq.com](https://console.groq.com).

---

## Usage

### Managing Tasks

1. Navigate to **Tasks** from the dashboard
2. Click **New Task** to create a task with title, description, priority, category, and due date
3. Add subtasks to break work into smaller steps
4. Toggle task status: todo → in progress → completed
5. Tasks with subtasks auto-update their status based on subtask completion

### Organizing with Categories

1. Go to **Categories** and create a new category
2. Choose a color and icon to visually distinguish it
3. Assign categories to tasks for filtering and organization

### Working with Teams

1. Navigate to **Teams** and create a team
2. Add members with roles (Admin, Developer, Designer, Tester, Viewer)
3. Team members receive invitation emails

### Creating Projects

1. Go to **Projects** and create a project within a team
2. Add project members with roles (Product Owner, Scrum Master, Developer, Designer, Tester)
3. Use the project board to manage epics, stories, backlog, and sprints

### Sprint Planning

1. Open a project and navigate to the **Board** tab
2. Create **Epics** to group related work
3. Add **User Stories** within epics (with acceptance criteria and story points)
4. Populate the **Product Backlog** with prioritized items
5. Create **Sprints** with goals and date ranges
6. Drag backlog items into sprint columns on the Kanban board

### Generating AI Tasks

1. Go to **AI Generator** from the navigation
2. Describe your project idea in the text area
3. Click **Generate** to receive structured task breakdowns with categories and subtasks
4. Review the generated tasks and save them to your task list

### Generating AI Sprints

1. Go to **AI Backlog** from the navigation
2. Describe your project idea and optionally set sprint duration
3. Click **Generate** to receive epics, user stories, backlog items, and sprint plans
4. Save to an existing project or create a new project from the results

---

## API

All API routes are prefixed with `/api` and require authentication. Rate limited to 30 requests/minute.

### AI Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/api/ai/tasks/generate` | Generate task breakdown from idea |
| `POST` | `/api/ai/backlog/generate` | Generate agile backlog from idea |
| `POST` | `/api/ai/tasks/save` | Save generated tasks |
| `POST` | `/api/ai/backlog/save` | Save backlog to a project |
| `POST` | `/api/ai/backlog/save-as-project` | Create new project from backlog |

### Teams

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/teams` | List user's teams |
| `POST` | `/api/teams` | Create a team |
| `GET` | `/api/teams/{team}` | Get team details |
| `PUT` | `/api/teams/{team}` | Update a team |
| `DELETE` | `/api/teams/{team}` | Delete a team |
| `POST` | `/api/teams/{team}/members` | Add member to team |
| `DELETE` | `/api/teams/{team}/members/{user}` | Remove member from team |

### Projects

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/projects` | List projects |
| `POST` | `/api/projects` | Create a project |
| `GET` | `/api/projects/{project}` | Get project details |
| `POST` | `/api/projects/{project}/members` | Add member to project |

### Agile Planning

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/api/projects/{project}/epics` | Create an epic |
| `GET` | `/api/projects/{project}/epics/{epic}` | Get epic details |
| `POST` | `/api/projects/{project}/stories` | Create a user story |
| `GET` | `/api/projects/{project}/stories/{userStory}` | Get story details |
| `POST` | `/api/projects/{project}/backlog` | Add backlog item |
| `POST` | `/api/projects/{project}/sprints` | Create a sprint |
| `GET` | `/api/projects/{project}/sprints/{sprint}` | Get sprint details |
| `POST` | `/api/projects/{project}/sprints/{sprint}/items` | Attach item to sprint |
| `DELETE` | `/api/projects/{project}/sprints/{sprint}/items` | Detach item from sprint |
| `GET` | `/api/projects/{project}/board` | Get Kanban board data |

---

## AI Features

### Provider

- **Groq API** with the LLaMA 3.3 70B Versatile model
- Configurable via `config/ai.php` and `.env` (`GROQ_API_KEY`, `GROQ_MODEL`)

### Task Breakdown Generator

- Accepts a natural language project idea
- Returns structured JSON with: project title, categories, tasks (with priorities and subtasks)
- Response is validated and parsed with JSON cleaning (strips markdown fences)

### Agile Backlog Generator

- Accepts a project idea and optional sprint duration
- Returns: epics, user stories (with acceptance criteria and story points), product backlog items, and sprint plans
- Stories include the "As a user, I want to... so that..." format

### Conversation Flow

1. User submits an idea via the frontend
2. Backend constructs system + user prompts
3. Groq API returns JSON response
4. Response is validated, parsed, and returned to the frontend
5. User reviews and optionally saves to the database

### Rate Limiting

- Groq API: 30 requests/minute per API endpoint (configurable in `config/ai.php`)
- API routes: 30 requests/minute per authenticated user

### Limitations

- AI responses depend on Groq API availability
- Generated content quality varies with the specificity of the input idea
- JSON parsing failures are caught and reported to the user

---

## Database

### Key Entities

| Entity | Description |
|--------|-------------|
| `users` | Application users with Fortify features |
| `tasks` | User tasks with status, priority, category, due date |
| `subtasks` | Child items of tasks with completion tracking |
| `categories` | User-defined task categories with colors and icons |
| `teams` | Groups of users with owner and members |
| `team_members` | Pivot: team membership with roles |
| `projects` | Projects belonging to teams |
| `project_members` | Pivot: project membership with roles |
| `epics` | Major feature groupings within projects |
| `user_stories` | Requirements within epics with story points |
| `product_backlogs` | Prioritized work items for projects |
| `sprints` | Time-boxed iterations with goals and dates |
| `sprint_tasks` | Pivot: backlog items assigned to sprints |
| `ai_generated_tasks` | Logged AI generation requests and responses |
| `testimonials` | User-submitted reviews and ratings |

### Relationships

```
User ──┬── hasMany ── Tasks ── hasMany ── Subtasks
       ├── hasMany ── Categories
       ├── hasMany ── Testimonials
       ├── hasMany ── AiGeneratedTasks
       ├── belongsToMany ── Teams (team_members)
       ├── hasMany ── OwnedTeams
       └── belongsToMany ── Projects (project_members)

Team ──┬── belongsTo ── User (owner)
       ├── belongsToMany ── Users (members)
       └── hasMany ── Projects

Project ──┬── belongsTo ── Team
          ├── belongsTo ── User (creator)
          ├── belongsToMany ── Users (members)
          ├── hasMany ── Epics ── hasMany ── UserStories
          ├── hasMany ── ProductBacklogs
          └── hasMany ── Sprints ── belongsToMany ── ProductBacklogs (sprint_tasks)
```

---

## Development

### Available Commands

```bash
# Install dependencies
composer install
npm install

# Start full dev environment (server, queue, logs, vite)
composer dev

# Or start individually
php artisan serve                    # HTTP server
php artisan queue:work               # Queue worker
php artisan pail                     # Log viewer
npm run dev                          # Vite dev server

# Database
php artisan migrate                  # Run migrations
php artisan migrate --seed           # Migrate with seeders
php artisan db:seed                  # Seed only

# Build
npm run build                        # Production build

# Code quality
./vendor/bin/pint                    # Laravel Pint (code style)

# Clear caches
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## Testing

```bash
# Run all tests
php artisan test

# Or via composer
composer test

# Run a specific test file
php artisan test --filter=TaskTest

# Run with verbose output
php artisan test -v
```

Tests are written with **PHPUnit 12** and located in `tests/Feature/` and `tests/Unit/`.

---

## Deployment

### Production Checklist

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Generate and secure the application key
3. Configure a production database (MySQL 8.4 recommended)
4. Set `GROQ_API_KEY` for AI features
5. Run `php artisan migrate --force`
6. Run `npm run build` for production assets
7. Run `php artisan optimize` to cache config, routes, and views
8. Configure a process manager (Supervisor) for queue workers
9. Set up a reverse proxy (Nginx/Apache) with HTTPS

### Recommended Stack

- **Server**: Laravel Forge, Vapor, or a VPS with Supervisor
- **Database**: MySQL 8.4 or PostgreSQL
- **Cache**: Redis
- **Queue**: Redis or database driver with Supervisor
- **CDN**: For static assets

---

## Security

- **Authentication**: Laravel Fortify with email/password, 2FA (TOTP), and passkeys (WebAuthn)
- **Email Verification**: Required before accessing protected routes
- **Authorization**: Ownership checks via `abort_unless()` on all resource operations
- **CSRF Protection**: Enabled by default on all web routes
- **Rate Limiting**: API routes limited to 30 requests/minute per user
- **Form Validation**: Dedicated Form Request classes for all inputs (16 request classes)
- **Password Hashing**: Bcrypt with configurable rounds (default 12)
- **Session Security**: Database-backed sessions with encryption support
- **SQL Injection**: Prevented by Eloquent ORM parameterized queries
- **API Key Security**: Groq API key stored in environment variables, never exposed to the frontend

---

## Performance

- **Database**: SQLite for local development, MySQL/PostgreSQL for production
- **Caching**: Database-backed cache with Redis support
- **Queue**: Database-backed queue for background jobs (email, notifications)
- **Asset Optimization**: Vite 8 with tree-shaking, code splitting, and hot module replacement
- **Font Loading**: Optimized Inter font via Bunny Fonts CDN
- **Landing Page Stats**: Cached for 15 minutes to reduce database queries
- **Pagination**: Server-side pagination for task lists (15 items per page)

---

## Roadmap

### Completed

- User authentication with Fortify (register, login, 2FA, passkeys)
- Email verification flow
- Task CRUD with subtasks and automatic status sync
- Category management with colors and icons
- Team creation and member management with roles
- Project creation within teams with member roles
- Epic and user story management
- Product backlog management
- Sprint planning with date ranges and goals
- Kanban board with drag-and-drop
- AI task breakdown generator (Groq API)
- AI agile backlog generator with sprint planning
- Save AI-generated backlogs to projects
- Create new projects from AI-generated backlogs
- Dashboard with statistics and progress tracking
- Testimonials system with featured display
- Transactional emails (welcome, invitations, task notifications)
- Dark mode with persistent preference
- RESTful API with rate limiting
- Docker development environment (Laravel Sail)
- Landing page with platform statistics

### Planned

- Real-time notifications via WebSockets (broadcasting)
- File attachments on tasks and projects
- Activity feed and audit logging
- Task comments and discussion threads
- Gantt chart view for project timelines
- Burndown charts for sprint tracking
- Custom fields for tasks
- Task dependencies and blockers
- Recurring tasks
- Time tracking per task
- Export reports (PDF/CSV)
- Mobile-responsive PWA
- Multi-language support (localization)
- Role-based access control policies (Spatie Permission)
- CI/CD pipeline with GitHub Actions

---

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Make your changes
4. Run tests (`php artisan test`)
5. Run the linter (`./vendor/bin/pint`)
6. Commit your changes (`git commit -m 'Add amazing feature'`)
7. Push to the branch (`git push origin feature/amazing-feature`)
8. Open a Pull Request

Please ensure your code follows the project's coding standards and includes tests for new functionality.

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## Author

**Ali** — Project creator and maintainer.
