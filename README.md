# Unitech Aircon HVAC Website

This project is a modern web application for an HVAC company, built with **Laravel 11**, **Inertia.js**, and **React**.

## Local Development Setup

To run this application locally for testing and development, you need a few prerequisites installed on your system.

### Prerequisites
1. **PHP 8.2 or higher**: Required for Laravel 11.
2. **Composer**: The PHP package manager (to install backend dependencies).
3. **Node.js & npm**: To compile the React frontend.
4. **Database**: Laravel 11 uses SQLite by default, which requires no extra setup. You can also use MySQL or PostgreSQL.

### Installation Steps

1. **Clone or unzip the repository**
   Open your terminal and navigate to the project directory.

2. **Install PHP Dependencies**
   Run the following command to install Laravel components:
   ```bash
   composer install
   ```

3. **Install Node.js Dependencies**
   Run this to install React, Tailwind, and Inertia components:
   ```bash
   npm install
   ```

4. **Environment Setup**
   Copy the example environment file:
   ```bash
   cp .env.example .env
   ```
   *If you are on Windows Command Prompt, use `copy .env.example .env`.*

5. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **Database Setup**
   Laravel 11 uses an SQLite database by default. Just run the migrations to create your tables:
   ```bash
   php artisan migrate
   ```
   *(If it asks to create the `database.sqlite` file, type `yes`)*

### Running the Application Locally

You need to run two processes simultaneously in two separate terminal windows.

**Terminal 1 (Backend - PHP Development Server):**
```bash
php artisan serve
```
*This starts the server at `http://localhost:8000`*

**Terminal 2 (Frontend - Vite Build Server):**
```bash
npm run dev
```
*This compiles the React code and provides Hot Module Replacement (HMR) for fast development.*

You can now visit **`http://localhost:8000`** in your browser.

---

## Hosting Guide (To Show to the Client)

To deploy this application to a live server so your client can review it, you have a few standard options.

### Option 1: Quick Deployment via Platform-as-a-Service (Railway / Render / Heroku)
*Best for quick, hassle-free demos without managing servers.*

1. Push your code to a GitHub repository.
2. Create an account on [Railway.app](https://railway.app/) or [Render.com](https://render.com/).
3. Connect your GitHub repository.
4. The platform will automatically detect it as a Laravel app.
5. Set the build command to: `composer install && npm install && npm run build`
6. Set the start command to serve the application (or use their default PHP Apache/Nginx builders).
7. Ensure your `.env` variables are configured in their dashboard (especially `APP_KEY`, `APP_URL`, and DB settings).

### Option 2: Traditional Shared Hosting (cPanel / Hostinger)
*Best if you already have a standard hosting plan.*

1. **Build the Frontend locally first:**
   Run `npm run build` on your computer. This compiles all React code into static assets inside the `public/build` folder.
2. **Zip the project:**
   Compress your entire project folder (exclude `node_modules` and `.git` to save space).
3. **Upload to cPanel:**
   - Upload the ZIP file to your server (usually outside the `public_html` directory for security, e.g., `/home/username/hvac-app`).
   - Extract the ZIP.
4. **Map the Public Directory:**
   Copy the contents of the `public` folder from your Laravel app into the `public_html` folder of your server.
5. **Update `index.php`:**
   Edit the `index.php` file inside `public_html` to point to the correct paths:
   ```php
   require __DIR__.'/../hvac-app/vendor/autoload.php';
   $app = require_once __DIR__.'/../hvac-app/bootstrap/app.php';
   ```
6. **Set `.env` File:**
   Update your `.env` file on the server with the live database credentials and set `APP_ENV=production` and `APP_DEBUG=false`.

### Option 3: VPS / Cloud Provider (AWS, DigitalOcean) with Laravel Forge
*Best for long-term production deployment.*

If you want the most robust hosting, use [Laravel Forge](https://forge.laravel.com/). You connect your server, connect your GitHub repo, and Forge handles the Nginx config, SSL certificates, and zero-downtime deployments automatically.
