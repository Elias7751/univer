# Uni-Notes

A comprehensive university notes sharing platform built with PHP.

## Project Structure

This project follows a clean, modular architecture with the following structure:

- **auth/** - Authentication pages (login, register, logout)
- **admin/** - Admin panel pages
- **student/** - Student dashboard pages
- **public/** - Public-facing pages
- **notifications/** - Notification system
- **includes/** - Reusable components (header, footer, navbar)
- **uploads/** - File upload directories (pending, approved, admin_uploads)
- **config/** - Configuration files
- **assets/** - Static assets (CSS, JS, images)
- **classes/** - PHP classes (Database, User, File, Notification, Rating)
- **api/** - API endpoints

## Features (Planned)

- User authentication and authorization
- Student file uploads with admin approval
- Subject-based file organization
- Rating and review system
- Notification system
- Admin dashboard with statistics
- File search and browse functionality

## Installation

1. Clone or download this project
2. Configure database settings in `config/database.php`
3. Import database schema (to be created)
4. Set proper permissions for `uploads/` directory
5. Access via web browser

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server with mod_rewrite enabled

## Status

This is a scaffolded project structure. Business logic implementation is pending.

## License

TBD
