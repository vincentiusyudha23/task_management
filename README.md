# Task Management Application

A web-based Task Management Application developed using Laravel. This application allows users to manage projects, create and organize tasks, set priorities, filter tasks by project, and rearrange tasks using drag-and-drop functionality.

## Features

- User Registration
- User Login and Logout
- Project Management (Create, Read, Update, Delete)
- Task Management (Create, Read, Update, Delete)
- Task Priority Management (High, Medium, Low)
- Filter Tasks by Project
- Drag-and-Drop Task Sorting
- Dynamic UI interactions without page reload

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL
- **Frontend:** Blade Template, HTML, CSS, JavaScript
- **CSS Framework:** Bootstrap
- **JavaScript Framework:** Alpine.js
- **DOM Manipulation:** jQuery
- **Drag and Drop:** jQuery UI Sortable
- **HTTP Requests:** Fetch API

## Requirements

Before installing the application, make sure you have:

- PHP 8.3 or higher
- Composer
- MySQL 8.0+ or compatible MariaDB
- A web browser

Required PHP extensions include PDO, PDO MySQL, Mbstring, OpenSSL, XML, Ctype, JSON, Tokenizer, and BCMath.

**Note:** Node.js and NPM are not required. Frontend libraries are loaded through CDN links.

## Installation Guide

### 1. Extract the Project ZIP

Extract the provided project ZIP file into your preferred directory.

Example:

```text
D:\Projects\task_management
```

Open the extracted project directory using Visual Studio Code or your preferred code editor.

Make sure you are inside the project root directory, where the `artisan` and `composer.json` files are located.

### 2. Install PHP Dependencies

Open a terminal inside the project directory and execute:

```bash
composer install
```

This command installs all required Laravel PHP dependencies.

### 3. Environment Configuration

Create the environment configuration file by copying `.env.example`.

**Windows Command Prompt:**

```cmd
copy .env.example .env
```

**Linux / macOS:**

```bash
cp .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

### 4. Create MySQL Database

Open phpMyAdmin or your preferred MySQL database management tool.

Create a new database named:

```sql
CREATE DATABASE task_management;
```

### 5. Configure Database Connection

Open the `.env` file and update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

Replace the database username and password with your actual MySQL credentials.

Make sure your MySQL server is running before proceeding.

### 6. Run Database Migrations

Execute the following command:

```bash
php artisan migrate
```

This command creates all required database tables, including:

- users
- projects
- tasks
- sessions
- password_reset_tokens
- cache
- jobs

### 7. Start the Application

Run the Laravel development server:

```bash
php artisan serve
```

The application will be available at:

http://127.0.0.1:8000

### 8. Access the Application

1. Open http://127.0.0.1:8000 in your browser.
2. Navigate to the Register page.
3. Create a new user account.
4. Log in using your registered credentials.
5. Start creating and managing projects.
6. Add tasks and assign priorities.
7. Filter tasks by project.
8. Use drag-and-drop to rearrange task positions.

## Deployment Guide

The following instructions describe how to deploy the application to a Linux server using Nginx, PHP-FPM, and MySQL.

### 1. Prepare the Server

Install and configure the following software:

- PHP 8.3+
- Composer
- MySQL Server
- Nginx
- PHP-FPM
- Required PHP extensions, including PDO MySQL

### 2. Upload and Extract the ZIP File

Upload the provided project ZIP file to your server.

Create the application directory:

```bash
sudo mkdir -p /var/www/task_management
```

Extract the ZIP file:

```bash
sudo unzip task_management.zip -d /var/www/task_management
```

Make sure the Laravel project files, including `artisan` and `composer.json`, are directly inside the application root directory.

### 3. Install Production Dependencies

Navigate to the application directory:

```bash
cd /var/www/task_management
```

Install the production dependencies:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
```

### 4. Configure the Production Environment

Create the production environment file:

```bash
cp .env.example .env
```

Configure the application settings:

```env
APP_NAME="Task Management"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

Configure the MySQL database connection:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Generate the application key for a new installation:

```bash
php artisan key:generate
```

For subsequent deployments, preserve the existing application key.

### 5. Create MySQL Database

Log in to MySQL:

```bash
sudo mysql
```

Create the production database:

```sql
CREATE DATABASE task_management
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Create a dedicated database user:

```sql
CREATE USER 'task_user'@'localhost'
IDENTIFIED BY 'your_secure_password';

GRANT ALL PRIVILEGES ON task_management.*
TO 'task_user'@'localhost';

FLUSH PRIVILEGES;

EXIT;
```

Update the `.env` file with the database credentials created above.

### 6. Run Database Migrations

Execute:

```bash
php artisan migrate --force
```

This creates all application tables in the production MySQL database.

### 7. Configure Directory Permissions

Set the correct permissions for Laravel runtime directories:

```bash
sudo chown -R www-data:www-data storage bootstrap/cache

sudo chmod -R 775 storage bootstrap/cache
```

Adjust the web server user and group according to your server configuration.

### 8. Configure Nginx

Configure your Nginx server block to point to the Laravel `public` directory.

Example:

```nginx
server {
    listen 80;
    server_name your-domain.com;

    root /var/www/task_management/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\. {
        deny all;
    }
}
```

Update the project directory, domain, and PHP-FPM socket according to your server configuration.

### 9. Optimize Laravel

Run the following command:

```bash
php artisan optimize
```

Configure HTTPS for your production domain before making the application publicly accessible.

The application should now be accessible through your configured domain.

## Important Notes

- MySQL is required for the application database.
- Node.js and NPM are not required.
- Frontend libraries are loaded through CDN links, so an internet connection is required.
- Never upload your production `.env` file to a public repository.
- Set `APP_DEBUG=false` in production.
- Always serve the application through the Laravel `public` directory.
- Use HTTPS in production.
- Back up your database regularly.