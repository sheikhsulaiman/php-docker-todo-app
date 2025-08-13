# Todo App Docker Commands

# Build and start all services
up:
	docker-compose up -d

# Build and start with logs visible
up-logs:
	docker-compose up

# Stop all services
down:
	docker-compose down

# Rebuild and start services
rebuild:
	docker-compose down
	docker-compose build --no-cache
	docker-compose up -d

# View logs
logs:
	docker-compose logs -f

# Access app container bash
bash-app:
	docker-compose exec app bash

# Access MySQL container
bash-db:
	docker-compose exec db mysql -u todouser -ptodopass todo_app

# Show running containers
ps:
	docker-compose ps

# Remove all containers and volumes (WARNING: This will delete all data!)
clean:
	docker-compose down -v
	docker system prune -f

# Install/update composer dependencies (if you add composer later)
composer-install:
	docker-compose exec app composer install

# Show database connection info
db-info:
	@echo "Database Connection Info:"
	@echo "Host: localhost"
	@echo "Port: 3306"
	@echo "Database: todo_app"
	@echo "Username: todouser"
	@echo "Password: todopass"
	@echo ""
	@echo "phpMyAdmin: http://localhost:8080"
	@echo "App URL: http://localhost:8000"

# Help command
help:
	@echo "Available commands:"
	@echo "  make up          - Start all services"
	@echo "  make up-logs     - Start with visible logs"
	@echo "  make down        - Stop all services"
	@echo "  make rebuild     - Rebuild and restart services"
	@echo "  make logs        - View container logs"
	@echo "  make bash-app    - Access app container"
	@echo "  make bash-db     - Access MySQL CLI"
	@echo "  make ps          - Show running containers"
	@echo "  make clean       - Remove all containers and data"
	@echo "  make db-info     - Show database connection details"