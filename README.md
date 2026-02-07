# Laravel Task Manager

A robust, modern task management application built with **Laravel 11**, designed for efficiency and visual clarity.

![Dashboard Preview](public/docs/dashboard-preview.png)

## Features

-   **Project Management**: Create and organize tasks within specific projects.
-   **Task Management**: Full CRUD operations for tasks and subtasks.
-   **Priority System**: Explicit 1-5 priority scale with visual "heat map" indicators.
-   **Visual Feedback**: Red-scale styling, custom modals, and empty states.
-   **Architecture**: Service-Repository pattern for clean, maintainable code.
-   **Dockerized**: Fully containerized environment using Laravel Sail.

## Tech Stack

-   **Backend**: Laravel 11 (PHP 8.2+)
-   **Database**: MySQL 8.0
-   **Frontend**: Blade Templates, TailwindCSS v3, Alpine.js

---

## Setup & Installation

You can run this project using **Docker** (recommended) or a **Local Environment**.

### Option 1: Docker (Recommended)
This method uses the project's included `Dockerfile` and `compose.yaml`. **No local PHP/Composer/Node required.**

**Prerequisites**: [Docker Desktop](https://www.docker.com/products/docker-desktop) installed.

1.  **Clone the repository**
    ```bash
    git clone git@github.com:PG-Momik/coalitiontechnologies-assessment.git
    cd coalitiontechnologies-assessment
    ```

2.  **Build the Docker Image**
    ```bash
    docker-compose -f compose.yaml build --no-cache
    ```

3.  **Install PHP Dependencies**
    Use the built image to run Composer:
    ```bash
    docker-compose -f compose.yaml run --rm laravel.test composer install
    ```

4.  **Configure Environment**
    ```bash
    cp .env.example .env
    ```
    *The default `.env` is pre-configured for Docker (DB_HOST=mysql).*

5.  **Start the Application**
    ```bash
    ./vendor/bin/sail up -d
    ```
    *Note: `sail` is a shortcut for `docker-compose` included in the project.*

6.  **Run Setup Commands**
    ```bash
    # Generate App Key
    ./vendor/bin/sail artisan key:generate

    # Run Migrations & Seed Data (Creates Demo Project)
    ./vendor/bin/sail artisan migrate:fresh 

    # Install Node Dependencies & Build Assets
    ./vendor/bin/sail npm install
    ./vendor/bin/sail npm run build
    ```

7.  **Access the App**
    Visit [http://localhost](http://localhost).

---

### Option 2: Local Environment (No Docker)
If you prefer running PHP and MySQL directly on your machine.

**Prerequisites**: PHP 8.2+, MySQL, Composer, Node.js & NPM.

1.  **Clone the repository**
    ```bash
    git clone git@github.com:PG-Momik/coalitiontechnologies-assessment.git
    cd coalitiontechnologies-assessment
    ```

2.  **Install Backend Dependencies**
    ```bash
    composer install
    ```

3.  **Configure Environment**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    > **Important**: Update your `.env` file with your local database credentials:
    ```dotenv
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=your_database_name
    DB_USERNAME=your_username
    DB_PASSWORD=your_password
    ```

4.  **Setup Database**
    Create a database matching `DB_DATABASE` in your MySQL server, then run:
    ```bash
    php artisan migrate:fresh --seed
    ```

5.  **Install Frontend Dependencies**
    ```bash
    npm install
    npm run build
    ```

6.  **Start Local Server**
    ```bash
    php artisan serve
    ```

7.  **Access the App**
    Visit [http://localhost:8000](http://localhost:8000).

---

## Code Structure

-   **`app/Repositories`**: Handles direct database queries and data retrieval logic.
-   **`app/Services`**: Contains business logic (e.g., reordering tasks, calculating priorities).
-   **`app/Http/Controllers`**: Handles HTTP requests and returns views/JSON.
-   **`resources/views`**:
    -   `tasks/index.blade.php`: Main dashboard view.
    -   `partials/task-item.blade.php`: Reusable component for individual tasks/subtasks.
