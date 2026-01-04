# Minecraft AI Mod Generator

A web application that generates Minecraft mods based on AI prompts.

## Features
- AI-powered mod generation (Mocked in this version)
- Pixel/Neon design
- Mod catalog with filtering
- User profiles and favorites
- Mod downloading (.zip)

## Tech Stack
- Backend: PHP 8.0+
- Database: SQLite
- Frontend: Vanilla JS, CSS3

## Setup
1. Clone the repository.
2. Initialize the database: `php init_db.php`
3. Configure your AI API key in `config/config.php` or set an environment variable.
4. Serve the project using a web server (e.g., `php -S localhost:8000`).

## Structure
- `src/`: Backend logic (MVC)
- `public/`: Frontend assets
- `config/`: Configuration
- `data/`: Database storage
- `uploads/`: Generated mod files
