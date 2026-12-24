# StudyZen — Study Smart, Stay Zen

StudyZen is a web application built for university students to organize their academic life. It centralizes subject management, exam scheduling, AI-powered study assistance, and time tracking in one place.

---

## Features

- **Authentication** — Register, login, password reset, role-based access (student / admin)
- **My Subjects** — Add subjects with difficulty level, required hours, and progress tracking
- **My Exams** — Schedule exams linked to subjects with countdown timers
- **Study Plan** — Auto-generate a personalized study planning based on available time slots
- **AI Assistant (Gemini)** — Three AI tools powered by Google Gemini:
  - Chatbot for study advice
  - Automatic revision sheet generator
  - Stress analysis and management
- **Pomodoro Timer** — Built-in focus timer with work/break cycles
- **Admin Dashboard** — Manage all users and exams from a dedicated admin panel

---

## Technologies Used

| Layer | Technology |
|---|---|
| Backend | PHP 8.2, Laravel 10 |
| Frontend | Blade, Tailwind CSS, Alpine.js, Bootstrap 5 |
| Database | MySQL |
| Build tool | Vite |
| AI API | Google Gemini (gemini-flash-latest) |
| Auth | Laravel Breeze |

---

## Project Structure

```
studyzen/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Business logic
│   │   │   ├── Auth/           # Authentication controllers
│   │   │   ├── AdminController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ExamenController.php
│   │   │   ├── IAController.php
│   │   │   ├── MatiereController.php
│   │   │   ├── PlanningController.php
│   │   │   └── PomodoroController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── User.php
│       ├── Matiere.php
│       ├── Examen.php
│       ├── Planning.php
│       ├── Disponibilite.php
│       └── SessionTravail.php
├── database/
│   ├── migrations/             # Database schema
│   └── seeders/                # Demo data
├── resources/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── examens/
│       ├── ia/
│       ├── layouts/
│       ├── matieres/
│       ├── planning/
│       ├── pomodoro/
│       └── profile/
├── routes/
│   ├── web.php
│   └── auth.php
├── .env.example
└── vite.config.js
```

---

## Requirements

- PHP >= 8.1
- Composer
- Node.js >= 18 and npm
- MySQL
- A [Google Gemini API key](https://aistudio.google.com/app/apikey) (free tier available)

---

## Installation and Configuration

### 1. Clone the repository

```bash
git clone https://github.com/ela-touhami/StudyZen.git
cd StudyZen
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install Node dependencies

```bash
npm install
```

### 4. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and fill in your database credentials and Gemini API key:

```env
DB_DATABASE=studyzen
DB_USERNAME=root
DB_PASSWORD=your_password

GEMINI_API_KEY=your_gemini_api_key
```

### 5. Create the database and run migrations

Create a MySQL database named `studyzen`, then run:

```bash
php artisan migrate
```

### 6. (Optional) Load demo data

```bash
php artisan db:seed
```

This creates the following demo accounts:

| Role | Email | Password |
|---|---|---|
| Admin | admin@studyzen.com | `admin123` |
| Student | ahmed@studyzen.com | `password` |
| Student | sarra@studyzen.com | `password` |
| Student | mohamed@studyzen.com | `password` |

---

## How to Run

Start both servers in separate terminals:

```bash
# Terminal 1 — Laravel backend
php artisan serve

# Terminal 2 — Vite asset compiler
npm run dev
```

Then open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

---

## Screenshots

> Add screenshots of the application here.

| Dashboard | AI Assistant | Study Plan |
|---|---|---|
| *(screenshot)* | *(screenshot)* | *(screenshot)* |

---

## License

This project is open source and available under the [MIT License](LICENSE).
