# 🛍️ Hanumant Accessories - E-Commerce Platform

A modern, full-featured e-commerce platform built with Laravel 12 for selling mobile accessories and electronics.

## ✨ Features

### Customer Features
- 🏪 Browse products with beautiful UI
- 🔍 View detailed product information
- 🛒 Shopping cart functionality
- 📦 Easy checkout process
- 💳 Multiple payment options (COD, Card, UPI)
- 📧 Contact form for customer support

### Admin Features
- 📊 Dashboard with analytics
- 📦 Product Management (Add, Edit, Delete)
- 🛍️ Order Management
- 📨 Contact Message Management
- 🔐 Secure authentication

## 🚀 Quick Setup (3-4 Commands)

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL Server

### Automated Setup (Recommended)

1. **Create Database**
   ```sql
   CREATE DATABASE hanumant_accessories;
   ```

2. **Run Setup Script**
   ```bash
   setup.bat
   ```
   This automatically installs dependencies, runs migrations, and seeds the database!

3. **Start Development Servers**
   ```bash
   # Terminal 1
   php artisan serve
   
   # Terminal 2
   npm run dev
   ```

4. **Access Application**
   - Frontend: http://localhost:8000
   - Admin Panel: http://localhost:8000/admin/login

### Manual Setup

If you prefer manual setup:

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
copy .env.example .env
php artisan key:generate

# 3. Run migrations and seed database
php artisan migrate:fresh --seed
php artisan storage:link

# 4. Start servers
php artisan serve    # Terminal 1
npm run dev          # Terminal 2
```

## 🔑 Default Credentials

### Admin Account
- **Email:** admin@hanumant.com
- **Password:** admin123

### Test User Account
- **Email:** test@example.com
- **Password:** password

## 📦 What's Included

The automated setup creates:

- ✅ All database tables
- ✅ Admin user account
- ✅ Test user accounts
- ✅ 12 sample products with images
- ✅ Complete application configuration

### Sample Products
- Wireless Earbuds (₹1,499)
- Fast Charger (₹799)
- Protective Case (₹499)
- Smartwatch (₹2,999)
- Bluetooth Speaker (₹1,299)
- Power Bank (₹1,099)
- Screen Protector (₹199)
- Car Mount (₹399)
- USB Cable (₹149)
- Mobile Stand (₹249)
- Selfie Stick (₹299)
- OTG Adapter (₹99)

## 📁 Project Structure

```
Hanumant-accessories/
├── app/                    # Application core
│   ├── Http/Controllers/   # Controllers
│   └── Models/            # Eloquent models
├── database/
│   ├── migrations/        # Database migrations
│   └── seeders/          # Database seeders
├── public/               # Public assets
├── resources/
│   ├── views/           # Blade templates
│   ├── css/             # Stylesheets
│   └── js/              # JavaScript files
├── routes/
│   └── web.php         # Web routes
├── setup.bat           # Automated setup script (Windows)
├── setup.sh            # Automated setup script (Linux/Mac)
└── QUICK_SETUP.txt     # Quick setup guide
```

## 🛠️ Useful Commands

### Development
```bash
php artisan serve              # Start development server
npm run dev                    # Start Vite dev server
php artisan migrate:fresh --seed  # Reset database
```

### Database
```bash
php artisan migrate            # Run migrations
php artisan db:seed           # Seed database
php artisan migrate:fresh     # Reset and re-migrate
```

### Cache Management
```bash
php artisan optimize:clear    # Clear all cache
php artisan config:clear      # Clear config cache
php artisan route:clear       # Clear route cache
php artisan view:clear        # Clear view cache
```

## 🔄 Resetting the Database

To reset everything and start fresh:

```bash
php artisan migrate:fresh --seed
```

This will drop all tables, recreate them, and re-seed with sample data.

## 🐛 Troubleshooting

### Database Connection Error
1. Ensure MySQL is running
2. Verify database exists: `hanumant_accessories`
3. Check `.env` credentials
4. Run: `php artisan config:clear`

### Port Already in Use
```bash
php artisan serve --port=8080
```

### Class Not Found
```bash
composer dump-autoload
```

### NPM Install Fails
```bash
rm -rf node_modules package-lock.json
npm install
```

## 📚 Documentation

- **Quick Setup Guide:** See `QUICK_SETUP.txt`
- **Detailed Setup:** See `PROJECT_SETUP_AND_RUN.txt`
- **Laravel Docs:** https://laravel.com/docs

## 🚢 Deployment

For production deployment:

```bash
# Update .env
APP_ENV=production
APP_DEBUG=false

# Build assets
npm run build

# Optimize
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 📋 Requirements

- PHP >= 8.2
- MySQL >= 5.7 or 8.0
- Composer
- Node.js >= 18
- NPM

## 🤝 Contributing

This is a college project for learning purposes.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Tech Stack

- **Backend:** Laravel 12
- **Frontend:** Blade Templates, Vite
- **Database:** MySQL
- **Styling:** CSS
- **Package Manager:** Composer, NPM

## 🎯 Getting Started for Team Members

1. Get the project files
2. Run `setup.bat`
3. Start servers with `php artisan serve` and `npm run dev`
4. Access at http://localhost:8000
5. Login with admin credentials

That's it! Everything is automated! 🎉

---

**Made with ❤️ for CLG Project**
