@echo off
REM ================================================================================
REM     HANUMANT ACCESSORIES - QUICK SETUP SCRIPT FOR WINDOWS
REM ================================================================================
REM This script will set up the entire project with just one command!
REM ================================================================================

echo.
echo ================================================================================
echo          HANUMANT ACCESSORIES - AUTOMATED PROJECT SETUP
echo ================================================================================
echo.

REM Check if .env file exists
if not exist .env (
    echo [1/6] Creating .env file from .env.example...
    copy .env.example .env
    echo ✓ .env file created successfully!
) else (
    echo [1/6] .env file already exists, skipping...
)

echo.
echo [2/6] Installing PHP dependencies (Composer)...
call composer install
if %errorlevel% neq 0 (
    echo ✗ Composer install failed! Please check if Composer is installed.
    pause
    exit /b 1
)
echo ✓ PHP dependencies installed successfully!

echo.
echo [3/6] Installing JavaScript dependencies (NPM)...
call npm install
if %errorlevel% neq 0 (
    echo ✗ NPM install failed! Please check if Node.js is installed.
    pause
    exit /b 1
)
echo ✓ JavaScript dependencies installed successfully!

echo.
echo [4/6] Generating application key...
php artisan key:generate
echo ✓ Application key generated successfully!

echo.
echo [5/6] Running database migrations...
php artisan migrate:fresh
if %errorlevel% neq 0 (
    echo.
    echo ✗ Migration failed! Please check:
    echo   - MySQL is running
    echo   - Database 'hanumant_accessories' exists
    echo   - Database credentials in .env are correct
    echo.
    echo To create database, run in MySQL:
    echo   CREATE DATABASE hanumant_accessories;
    echo.
    pause
    exit /b 1
)
echo ✓ Database migrations completed successfully!

echo.
echo [6/6] Seeding database with sample data...
php artisan db:seed
echo ✓ Database seeded successfully!

echo.
echo [BONUS] Creating storage symlink...
php artisan storage:link
echo ✓ Storage symlink created!

echo.
echo ================================================================================
echo                          SETUP COMPLETED SUCCESSFULLY! 🎉
echo ================================================================================
echo.
echo Your Hanumant Accessories project is ready to run!
echo.
echo 📧 ADMIN LOGIN CREDENTIALS:
echo    Email: admin@hanumant.com
echo    Password: admin123
echo.
echo 📧 TEST USER CREDENTIALS:
echo    Email: test@example.com
echo    Password: password
echo.
echo ================================================================================
echo                          HOW TO RUN THE PROJECT
echo ================================================================================
echo.
echo Open TWO separate command prompts in this directory and run:
echo.
echo   Terminal 1: php artisan serve
echo   Terminal 2: npm run dev
echo.
echo Then open your browser at: http://localhost:8000
echo.
echo ================================================================================
echo.
pause
