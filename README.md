# PHP Todo App with Docker

A complete Todo application built with PHP, MySQL, and Docker for learning PHP fundamentals.

## Features

- ✅ User Registration & Authentication
- ✅ Secure Password Hashing
- ✅ CRUD Operations for Todos
- ✅ MySQL Database Integration
- ✅ Responsive Bootstrap UI
- ✅ Docker Development Environment
- ✅ phpMyAdmin for Database Management

## Tech Stack

- **Backend**: PHP 8.2
- **Database**: MySQL 8.0
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Development**: Docker, Docker Compose, VS Code

## Prerequisites

- [Docker](https://www.docker.com/get-started) installed
- [Docker Compose](https://docs.docker.com/compose/install/) installed
- [VS Code](https://code.visualstudio.com/) (recommended)
- [Git](https://git-scm.com/) (optional)

## Quick Start

### 1. Clone or Create Project Directory

```bash
mkdir todo-app
cd todo-app
```

### 2. Create All Project Files

Follow the artifacts provided in the setup guide to create all necessary files.

### 3. Set Up Directory Structure

```
todo-app/
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── css/
│   └── style.css
├── js/
│   └── script.js
├── database/
│   └── init.sql
├── .vscode/
│   ├── settings.json
│   └── extensions.json
├── docker-compose.yml
├── Dockerfile
├── Makefile
├── .gitignore
├── README.md
└── [PHP files: index.php, login.php, register.php, dashboard.php, logout.php]
```

### 4. Start the Application

```bash
# Using Make (recommended)
make up

# Or using Docker Compose directly
docker-compose up -d
```

### 5. Access the Application

- **Todo App**: http://localhost:8000
- **phpMyAdmin**: http://localhost:8080
- **MySQL**: localhost:3306

### 6. Test Login

Use these test credentials:

- **Email**: test@example.com
- **Password**: password

## Development Commands

```bash
# Start services
make up

# Stop services
make down

# Rebuild containers
make rebuild

# View logs
make logs

# Access app container
make bash-app

# Access MySQL CLI
make bash-db

# Show connection info
make db-info

# Get help
make help
```

## Database Schema

### Users Table

- id (Primary Key)
- email (Unique)
- password (Hashed)
- created_at

### Todos Table

- id (Primary Key)
- user_id (Foreign Key)
- title
- description
- is_completed
- created_at
- updated_at

## Learning Objectives

This project covers:

1. **PHP Fundamentals**

   - Variables, arrays, loops
   - Functions and classes
   - Include/require statements
   - Form handling ($\_POST, $\_GET)

2. **Database Operations**

   - PDO (PHP Data Objects)
   - Prepared statements
   - CRUD operations
   - Database relationships

3. **Security Best Practices**

   - Password hashing
   - SQL injection prevention
   - XSS protection
   - Session management

4. **Web Development**

   - HTML forms
   - CSS styling
   - JavaScript interactivity
   - Responsive design

5. **Development Environment**
   - Docker containerization
   - Database management
   - Version control

## Project Structure Explanation

- **config/**: Database configuration
- **includes/**: Reusable PHP templates
- **css/**: Custom styles
- **js/**: JavaScript functionality
- **database/**: Database initialization
- **.vscode/**: VS Code settings and extensions

## Troubleshooting

### Common Issues

1. **Port already in use**

   ```bash
   # Change ports in docker-compose.yml
   ports:
     - "8001:80"  # Instead of 8000:80
   ```

2. **Database connection failed**

   ```bash
   # Check if MySQL container is running
   docker-compose ps

   # Restart services
   make rebuild
   ```

3. **Permission issues**
   ```bash
   # Fix permissions
   sudo chown -R $USER:$USER .
   ```

### Viewing Logs

```bash
# All services
make logs

# Specific service
docker-compose logs app
docker-compose logs db
```

## Next Steps

Once you master this application, try adding:

1. **Features**

   - Edit todos functionality
   - Categories/tags
   - Due dates and priorities
   - File attachments
   - Search and filtering

2. **Advanced Topics**

   - Composer for dependencies
   - MVC architecture
   - API endpoints (JSON)
   - Unit testing
   - Caching (Redis)

3. **Deployment**
   - Production Docker setup
   - Environment variables
   - SSL certificates
   - CI/CD pipelines

## Contributing

Feel free to submit issues and enhancement requests!

## License

This project is open source and available under the MIT License.
