# Laravel Charts Application

📊 A modern Laravel application with comprehensive charting capabilities using Chart.js. This project demonstrates how to integrate Chart.js with Laravel to display various types of interactive data visualizations including pie charts, bar charts, line charts, scatter plots, radar charts, doughnut charts, and bubble charts.

---

## Table of Contents

- [Features](#features)
- [Installed Packages](#installed-packages)
- [Project Structure](#project-structure)
- [Quick Start](#quick-start)
- [Database Setup](#database-setup)
- [Usage](#usage)
- [Available Routes](#available-routes)
- [Chart Types](#chart-types)
- [Installation in New Project](#installation-in-new-project)

---

## Features

✨ **7 Different Chart Types:**
- 🥧 Pie Charts - Show proportional distribution
- 📊 Bar Charts - Compare values across categories
- 📈 Line Charts - Track trends over time
- 🍩 Doughnut Charts - Similar to pie, with a hole in the center
- 🔵 Scatter Charts - Display X-Y relationships
- 🎯 Radar Charts - Multi-dimensional parameter comparison
- 🫧 Bubble Charts - Three-dimensional data visualization

✅ **Fully Responsive** - Works on desktop, tablet, and mobile devices

✅ **Laravel Integration** - Uses Laravel Models, Controllers, and Blade templates

✅ **Database Backed** - All chart data stored in MySQL database

✅ **Pre-seeded Data** - Sample data ready for immediate use

---

## Installed Packages

### Core Framework
- **laravel/framework** (v12) - The PHP web framework

### Frontend & Charting
- **Chart.js** (via CDN) - JavaScript charting library
  - Latest version from CDN: `https://cdn.jsdelivr.net/npm/chart.js`
  - Supports multiple chart types and interactive features
  - No npm installation required

### Package Management
- **composer** - PHP dependency manager (for backend packages)

---

## Project Structure

```
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ChartController.php       # Handles chart display logic
│   └── Models/
│       └── Chart.php                     # Chart data model
├── database/
│   ├── migrations/
│   │   └── 2024_05_19_000000_create_charts_table.php
│   └── seeders/
│       ├── ChartSeeder.php              # Pre-populates sample data
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       └── charts/
│           └── index.blade.php          # Main chart display page
├── routes/
│   └── web.php                          # Application routes
└── composer.json                        # PHP dependencies
```

---

## Quick Start

### Prerequisites

- PHP 8.1 or higher
- MySQL/MariaDB
- Composer installed
- A web server (Apache/Nginx or use `php artisan serve`)

### 1. Installation

```bash
# Clone or navigate to your project directory
cd ist24laravel_ex

# Install PHP dependencies
composer install

# Create .env file (if not exists)
cp .env.example .env

# Generate application key
php artisan key:generate

# Update your database credentials in .env file
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=your_database
# DB_USERNAME=root
# DB_PASSWORD=
```

### 2. Database Setup

```bash
# Run all pending migrations (creates tables)
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

### 3. Start Development Server

```bash
# Start Laravel development server (runs on http://127.0.0.1:8000)
php artisan serve
```

### 4. View Charts

Open your browser and navigate to:
```
http://127.0.0.1:8000/charts
```

---

## Database Setup

### Charts Table Schema

The application creates a `charts` table with the following structure:

```sql
CREATE TABLE charts (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),           -- Chart label/name
    x FLOAT,                     -- X-axis value
    y FLOAT,                     -- Y-axis value
    category VARCHAR(255),       -- Chart type: pie, bar, line, etc.
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Sample Data Included

The `ChartSeeder` automatically populates the database with sample data for all 7 chart types:

| Category | Records | Description |
|----------|---------|-------------|
| pie | 4 | Product distribution |
| bar | 5 | Monthly sales data |
| line | 4 | Weekly growth trends |
| scatter | 5 | X-Y relationship points |
| doughnut | 3 | Group distribution |
| radar | 5 | Multi-dimensional parameters |
| bubble | 4 | Three-dimensional data |

**Total: 30 sample records**

---

## Usage

### View All Charts

Navigate to `/charts` to see all chart types displayed on a single page with sample data.

### Access Individual Chart Data

The application provides data grouped by chart type through the controller.

### Modify Chart Data

You can modify the sample data in:
```
database/seeders/ChartSeeder.php
```

Or add new data directly to the database:

```bash
# Access Laravel Tinker CLI
php artisan tinker

# Add a new chart data point
>>> App\Models\Chart::create([
    'name' => 'New Label',
    'x' => 10,
    'y' => 25,
    'category' => 'bar'
]);
```

### Customize Charts in Blade

Edit the chart configuration in:
```
resources/views/charts/index.blade.php
```

Each chart is initialized with Chart.js options that can be customized:
- Colors
- Legends
- Tooltips
- Animations
- Grid settings

---

## Available Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/charts` | GET | Display all chart types |
| `/charts/{type}` | GET | Display specific chart by type (pie, bar, line, etc.) |

---

## Chart Types

### 1. Pie Chart 🥧
- **Use Case:** Show percentage distribution
- **Data Requirements:** Labels and values (y-axis only)
- **Example:** Product sales distribution

### 2. Bar Chart 📊
- **Use Case:** Compare values across categories
- **Data Requirements:** Labels (x-axis) and values (y-axis)
- **Example:** Monthly revenue comparison

### 3. Line Chart 📈
- **Use Case:** Display trends over time
- **Data Requirements:** Time labels and sequential values
- **Example:** Weekly growth progression

### 4. Doughnut Chart 🍩
- **Use Case:** Similar to pie charts, alternative visual style
- **Data Requirements:** Labels and values
- **Example:** Team workload distribution

### 5. Scatter Chart 🔵
- **Use Case:** Show relationships between two variables
- **Data Requirements:** X and Y coordinates
- **Example:** Performance vs. Experience correlation

### 6. Radar Chart 🎯
- **Use Case:** Compare multiple parameters for single items
- **Data Requirements:** Multiple labeled values
- **Example:** Skills assessment matrix

### 7. Bubble Chart 🫧
- **Use Case:** Display three dimensions of data
- **Data Requirements:** X, Y coordinates and size (radius)
- **Example:** Product analysis with market size

---

## Installation in New Project

### Step 1: Create New Laravel Project

```bash
composer create-project laravel/laravel new-project
cd new-project
```

### Step 2: Create Migration

Create a new migration file:
```bash
php artisan make:migration create_charts_table
```

Copy this content into your migration file:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->float('x')->nullable();
            $table->float('y')->nullable();
            $table->string('category')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charts');
    }
};
```

### Step 3: Create Model

```bash
php artisan make:model Chart
```

Add this to `app/Models/Chart.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chart extends Model
{
    protected $fillable = ['name', 'x', 'y', 'category'];
    
    protected $casts = [
        'x' => 'float',
        'y' => 'float',
    ];
}
```

### Step 4: Create Seeder

```bash
php artisan make:seeder ChartSeeder
```

Copy the content from `database/seeders/ChartSeeder.php` from this project.

### Step 5: Create Controller

```bash
php artisan make:controller ChartController
```

Copy the content from `app/Http/Controllers/ChartController.php` from this project.

### Step 6: Create Views

```bash
mkdir -p resources/views/charts
```

Copy `resources/views/charts/index.blade.php` to your new project.

### Step 7: Update Routes

Add to `routes/web.php`:

```php
use App\Http\Controllers\ChartController;

Route::get('/charts', [ChartController::class, 'index'])->name('charts.index');
Route::get('/charts/{type}', [ChartController::class, 'show'])->name('charts.show');
```

### Step 8: Run Migrations & Seeds

```bash
php artisan migrate
php artisan db:seed
```

### Step 9: Start Server

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000/charts`

---

## File Reference

| File | Purpose |
|------|---------|
| `app/Http/Controllers/ChartController.php` | Handles requests, fetches data, returns views |
| `app/Models/Chart.php` | Defines Chart model and database interactions |
| `database/migrations/2024_05_19_000000_create_charts_table.php` | Creates charts table schema |
| `database/seeders/ChartSeeder.php` | Populates database with sample data |
| `resources/views/charts/index.blade.php` | Main chart display template with Chart.js configuration |
| `routes/web.php` | Application routes |

---

---

## Chart.js Configuration

The application uses **Chart.js** (latest CDN version) with customizations for:

- **Responsive Design:** Charts adapt to container size
- **Color Schemes:** Custom color palettes for each chart type
- **Animations:** Smooth transitions and interactive features
- **Tooltips:** Data display on hover
- **Legends:** Clear label identification

### Customization

To modify chart appearance, edit `resources/views/charts/index.blade.php`:

```javascript
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [...],
        datasets: [{
            label: 'Your Label',
            data: [...],
            backgroundColor: '#667eea',  // Change colors here
            borderRadius: 5              // Adjust borders
        }]
    },
    options: {
        // Customize behavior here
    }
});
```

---

## Environment Variables

Key `.env` settings for this project:

```env
APP_NAME=Laravel
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ist24laravel
DB_USERNAME=root
DB_PASSWORD=
```

---

## Performance Notes

- **Database:** Queries are optimized using Laravel's Eloquent ORM
- **Frontend:** Chart.js is lightweight (~14KB gzipped)
- **Caching:** Can be enhanced using Laravel's caching layer
- **Scalability:** Add indexes on `category` column for large datasets

---

## License

This project is built on Laravel, which is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).

---

## Support & Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Chart.js Documentation](https://www.chartjs.org/docs/latest/)
- [Laravel Blade Templates](https://laravel.com/docs/blade)
- [Eloquent ORM Guide](https://laravel.com/docs/eloquent)

---

**Created:** May 2024  
**Version:** 1.0  
**Status:** Production Ready

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Screenshots

![Pic](docs/chart.jpg)
