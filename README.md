# Advanced Digital Learning Effectiveness Analytics

A comprehensive LMS and Learning Analytics Platform tailored with dynamic dark mode, robust video progress tracking, and intelligent analytics.

## System Requirements
- PHP 8.1 or higher
- MySQL / MariaDB (XAMPP/WAMP/LAMP recommended)
- PDO Extension Enabled in PHP
- A local server (Apache or Nginx)

## Installation Guide (Running on a new system)

### Step 1: Clone or Copy the Repository
Copy the entire `Advanced-Digital-Learning` folder into your local web server's root directory. 
- For XAMPP (Windows): `C:\xampp\htdocs\Advanced-Digital-Learning`
- For MAMP (Mac): `/Applications/MAMP/htdocs/Advanced-Digital-Learning`
- For LAMP (Linux): `/var/www/html/Advanced-Digital-Learning`

### Step 2: Database Setup
1. Open your database management tool (e.g., phpMyAdmin usually at `http://localhost/phpmyadmin`).
2. Create a new database named **exactly**: `advanced_digital_learning`
3. Import the provided SQL dump file:
   - Navigate to the **Import** tab.
   - Choose the file located at: `database/advanced_digital_learning.sql`
   - Click "Go" or "Import". This will reconstruct the entire schema, dummy data, and system configurations.

### Step 3: Database Configuration (Optional)
If your MySQL root user has a password (unlike the XAMPP default), you will need to update the connection string.
1. Open `config/database.php`
2. Update the credentials:
```php
$host = 'localhost';
$username = 'root'; // Change if needed
$password = 'your_password_here'; // Insert password if your DB requires it
$database = 'advanced_digital_learning';
```

### Step 4: Access the Application
1. Start your Apache and MySQL servers.
2. Open your web browser.
3. Navigate to: `http://localhost/Advanced-Digital-Learning`

## Default Login Credentials
Use the following credentials to access the different modules (assuming the default SQL dump was imported):

**Admin Access:**
- Email: `admin@example.com` (Check DB for exact email if changed)
- Password: `password`

**Faculty Access:**
- Email: `faculty@example.com`
- Password: `password`

**Student Access:**
- Email: `student@example.com` (or create a new one on the registration page)
- Password: `password`

## Key Features Implemented
- **Global Dark Mode**: Full UI persistence leveraging CSS variables and LocalStorage.
- **Smart Progress Tracking**: Async SQL transactions prevent data collisions during video streaming.
- **Robust Role Architecture**: Hardened `requireRole()` checks prevent unauthorized endpoint access.
- **Dynamic Analytics**: Real-time Chart.js dashboards rendering student performance metrics.
