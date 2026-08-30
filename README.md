# Employee & Task Management System

> A modern, responsive web application for managing employees, companies, and task tracking with automated work time generation.

[![Laravel](https://img.shields.io/badge/Laravel-10-red.svg)](https://laravel.com)
[![Blade](https://img.shields.io/badge/Blade-Templates-orange.svg)](https://laravel.com/docs/blade)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3-38B2AC.svg)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## 📋 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [Quick Start](#-quick-start)
- [Tech Stack](#-tech-stack)
- [Installation](#-installation)
- [Documentation](#-documentation)
- [Project Structure](#-project-structure)
- [API Endpoints](#-api-endpoints)
- [Contributing](#-contributing)
- [License](#-license)

---

## ✨ Features

### Core Modules
- 📊 **Dashboard** - Real-time statistics and recent employee overview
- 👥 **Employee Management** - Complete CRUD with company assignments
- 🏢 **Company Management** - Company profiles with logo uploads
- ✅ **Task Management** - Customizable tasks with multiple choice options
- 🔗 **Task Assignment** - Assign tasks to employees with choice selection

### Data Management
- 🔍 **Advanced Search** - Real-time search across all modules
- 🎯 **Smart Filtering** - Filter employees by company
- ↕️ **Column Sorting** - Sort any column ascending/descending
- 📥 **Excel Export** - Export to .xlsx with formatting
- 📄 **PDF Export** - Professional PDF reports with branding

### Automation
- ⏱️ **Auto Work Times** - Daily generation of random work schedules (8 AM - 4 PM)
- 🔄 **Queue System** - Background job processing
- 📅 **Task Scheduler** - Automated daily tasks

### UI/UX
- 📱 **Fully Responsive** - Desktop, tablet, and mobile optimized
- 🎨 **Modern Design** - Clean, professional interface
- 🧭 **Sidebar Navigation** - Easy access to all modules
- ⚡ **Fast & Smooth** - Optimized performance with Vite
- 🌙 **Professional Theme** - Consistent color scheme and typography

---

## 🖼️ Screenshots

### Dashboard
Modern overview with statistics and recent employees

### Employee Management
Complete employee records with task assignments

### Company Management
Company profiles with logo upload capability

### Task Management
Create tasks with customizable choice options

---

## 🚀 Quick Start

### Automated Setup (Recommended)

```bash
# 1. Run setup script
setup.bat

# 2. Create database in HeidiSQL
# Database name: saudi_employee_management

# 3. Run migrations
php artisan migrate

# 4. Start server
php artisan serve

# 5. Open browser
http://localhost:8000
```

### Manual Setup

```bash
# Install dependencies
composer install
npm install

# Setup environment
copy .env.example .env
php artisan key:generate

# Configure database in .env
# DB_DATABASE=saudi_employee_management

# Run migrations
php artisan migrate
php artisan storage:link

# Start servers (2 terminals)
php artisan serve          # Terminal 1
php artisan queue:work     # Terminal 2
```

**📖 For detailed instructions, see [QUICK_START.md](QUICK_START.md)**

---

## 🛠️ Tech Stack

### Backend
- **Framework:** Laravel 10
- **Language:** PHP 8.1+
- **Database:** MySQL
- **Queue:** Database driver
- **Export:** Maatwebsite/Excel, DomPDF

### Frontend
- **Template Engine:** Blade
- **Styling:** TailwindCSS 3
- **Icons:** Lucide
- **Forms:** Traditional HTML Forms

### DevOps
- **Server:** Laragon (Development)
- **Package Manager:** Composer, NPM
- **Version Control:** Git

---

## 📦 Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7+
- Laragon (or any web server)

### Step-by-Step Guide

**1. Install Dependencies**
```bash
composer install
```

**2. Environment Configuration**
```bash
copy .env.example .env
php artisan key:generate
```

**3. Database Setup**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saudi_employee_management
DB_USERNAME=root
DB_PASSWORD=
```

**4. Run Migrations**
```bash
php artisan migrate
```

**5. Create Storage Link**
```bash
php artisan storage:link
```

**6. Start Development Servers**
```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 - Queue Worker
php artisan queue:work
```

**7. Access Application**
```
http://localhost:8000
```

**📖 For troubleshooting, see [TROUBLESHOOTING.md](TROUBLESHOOTING.md)**

---

## 📚 Documentation

| Document | Description |
|----------|-------------|
| [INSTALLATION.md](INSTALLATION.md) | Detailed installation guide with troubleshooting |
| [QUICK_START.md](QUICK_START.md) | Get started in 5 minutes |
| [FEATURES.md](FEATURES.md) | Complete feature documentation |
| [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md) | Project overview and architecture |
| [TROUBLESHOOTING.md](TROUBLESHOOTING.md) | Common issues and solutions |

---

## 📁 Project Structure

```
saudi/
├── app/
│   ├── Http/Controllers/     # Web Controllers
│   ├── Models/               # Eloquent Models
│   ├── Jobs/                 # Queue Jobs
│   └── Exports/              # Export Classes
├── database/
│   └── migrations/           # Database Migrations
├── resources/
│   ├── css/                  # Styles
│   └── views/                # Blade Templates
│       ├── layouts/          # Layout Templates
│       ├── companies/        # Company Views
│       ├── employees/        # Employee Views
│       └── tasks/            # Task Views
├── routes/
│   ├── api.php               # API Routes
│   └── web.php               # Web Routes
├── public/                   # Public Assets
├── storage/                  # File Storage
├── setup.bat                 # Automated Setup
└── Documentation Files
```

---

## 🔌 API Endpoints

### Companies
```
GET    /api/companies              List all companies
POST   /api/companies              Create company
PUT    /api/companies/{id}         Update company
DELETE /api/companies/{id}         Delete company
```

### Employees
```
GET    /api/employees              List all employees
POST   /api/employees              Create employee
PUT    /api/employees/{id}         Update employee
DELETE /api/employees/{id}         Delete employee
POST   /api/employees/{id}/assign-tasks  Assign tasks
```

### Tasks
```
GET    /api/tasks                  List all tasks
POST   /api/tasks                  Create task
PUT    /api/tasks/{id}             Update task
DELETE /api/tasks/{id}             Delete task
```

### Export
```
GET    /api/export/{type}/{format} Export data (excel/pdf)
```

### Stats
```
GET    /api/stats                  Dashboard statistics
```

**📖 For complete API documentation, see [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)**

---

## 🗄️ Database Schema

### Tables
- **companies** - Company information and logos
- **employees** - Employee records with company relations
- **tasks** - Task definitions with JSON choices
- **employee_tasks** - Pivot table for task assignments
- **work_times** - Automated work time records
- **jobs** - Queue job processing

### Relationships
```
Company (1) ──→ (N) Employee
Employee (N) ←→ (N) Task (via employee_tasks)
Employee (1) ──→ (N) WorkTime
```

---

## 🎯 Usage Examples

### Add a Company
1. Navigate to **Companies**
2. Click **Add Company**
3. Enter name and upload logo
4. Click **Create**

### Assign Tasks to Employee
1. Go to **Employees**
2. Click clipboard icon on employee
3. Select tasks and choices
4. Click **Assign Tasks**

### Export Data
1. Use search/filter to refine data
2. Click **Excel** or **PDF** button
3. File downloads automatically

**📖 For detailed usage, see [FEATURES.md](FEATURES.md)**

---

## 🔐 Security

- ✅ CSRF Protection
- ✅ SQL Injection Prevention (Eloquent ORM)
- ✅ XSS Prevention (React escaping)
- ✅ File Upload Validation
- ✅ Mass Assignment Protection
- ✅ Foreign Key Constraints

---

## 🚀 Deployment

### Production Optimization
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Environment
```env
APP_ENV=production
APP_DEBUG=false
```

**📖 For deployment guide, see [INSTALLATION.md](INSTALLATION.md)**

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Author

**Employee & Task Management System**  
Version 1.0.0  
Created: May 2, 2026

---

## 🙏 Acknowledgments

- Laravel Framework
- Blade Template Engine
- TailwindCSS
- Lucide Icons
- Maatwebsite Excel
- DomPDF

---

## 📞 Support

For issues and questions:
- Check [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
- Review [Documentation](#-documentation)
- Check Laravel/React documentation

---

**⭐ If you find this project useful, please consider giving it a star!**
