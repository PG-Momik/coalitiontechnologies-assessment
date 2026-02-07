# Laravel Task Manager

A simple, robust task management application built with Laravel 11.

## Features

- **Project Management**: Create projects to organize tasks.
- **Task Management**: Create, Edit, Delete tasks within projects.
- **Drag & Drop Reordering**: tasks can be reordered via drag and drop, automatically updating their priority.
- **Project Filtering**: Filter tasks by project.
- **Service-Repository Pattern**: Clean architecture separating business logic and data access.
- **Dockerized**: Fully containerized environment using Laravel Sail.

## Tech Stack

- **Framework**: Laravel 11
- **Language**: PHP 8.4
- **Database**: MySQL 8.0
- **Frontend**: Blade Templates, TailwindCSS, Alpine.js, SortableJS

## Setup & Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd <repository-directory>
   ```

2. **Configure Environment**
   ```bash
   cp .env.example .env
   ```
   *Note: Taking advantage of Laravel Sail, the default `.env` settings usually work out of the box.*

3. **Start Docker Environment**
   ```bash
   ./vendor/bin/sail up -d
   ```

4. **Install Dependencies & Migrate**
   ```bash
   # Install PHP dependencies
   ./vendor/bin/sail composer install

   # Generate Key
   ./vendor/bin/sail artisan key:generate

   # Run Migrations
   ./vendor/bin/sail artisan migrate

   # Install Node dependencies & Build Assets
   ./vendor/bin/sail npm install
   ./vendor/bin/sail npm run build
   ```

5. **Access the Application**
   Open [http://localhost](http://localhost) in your browser.

## Code Structure

- **Repositories**: `app/Repositories` (Data access logic)
- **Services**: `app/Services` (Business logic, e.g., reordering)
- **Controllers**: `app/Http/Controllers` (HTTP handling)
- **Views**: `resources/views/tasks` (Frontend UI)
