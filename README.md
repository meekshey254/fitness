# Fitness Application

A modern web application for fitness class management with user authentication and class registration.

## Features

- User registration and authentication
- Class management (admin only)
- Class registration for users
- Responsive design
- Secure password hashing
- RESTful API endpoints

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) with mod_rewrite enabled
- Composer (for PHP dependencies)

## Installation

1. Clone the repository:
   ```bash
   git clone [repository-url]
   cd fitness
   ```

2. Import the database schema:
   ```bash
   mysql -u [username] -p fitness_db < database/schema.sql
   ```

3. Configure the database connection in `config/database.php`:
   ```php
   define('DB_SERVER', 'localhost');
   define('DB_USERNAME', 'your_username');
   define('DB_PASSWORD', 'your_password');
   define('DB_NAME', 'fitness_db');
   ```

4. Set up your web server to point to the `fitness` directory.

5. Make sure the following directories are writable by the web server:
   - `uploads/` (if you plan to handle file uploads)

## Default Admin Account

- **Email**: admin@example.com
- **Password**: admin123

## API Endpoints

### Authentication
- `POST /api/register` - Register a new user
- `POST /api/login` - User login
- `POST /api/logout` - User logout

### Classes
- `GET /api/classes` - Get all active classes
- `GET /api/classes/{id}` - Get a specific class
- `POST /api/classes` - Create a new class (admin only)
- `PUT /api/classes/{id}` - Update a class (admin only)
- `DELETE /api/classes/{id}` - Delete a class (admin only)
- `POST /api/register-class` - Register for a class

## Frontend

The frontend is built with vanilla JavaScript and uses the following libraries:
- Bootstrap 5.1.3 for styling
- Remix Icons for icons
- ScrollReveal for animations

## Security

- Passwords are hashed using PHP's `password_hash()`
- SQL injection prevention using prepared statements
- CSRF protection (recommended to implement)
- Input validation and sanitization

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.
