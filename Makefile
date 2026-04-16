# Project container names
APP_CONTAINER=ipais-app
NODE_CONTAINER=ipais-node

# Start containers
up:
	docker compose up -d --build

# Stop containers
down:
	docker compose down

# stop containers and remove volumes (use with caution, as this will delete your database data)
down-volumes:
	docker compose down -v

# Restart containers
restart:
	docker compose down && docker compose up -d --build

# Enter containers
bash:
	docker exec -it $(APP_CONTAINER) bash

bash-node:
	docker exec -it $(NODE_CONTAINER) sh

# Install dependencies (PHP & Node)
install:
	docker exec -it $(APP_CONTAINER) composer install
	docker exec -it $(NODE_CONTAINER) npm install


# Generate app key
key:
	docker exec -it $(APP_CONTAINER) php artisan key:generate

# Run migrations
migrate:
	docker exec -it $(APP_CONTAINER) php artisan migrate

# Apply migrations and seed data
seed:
	docker exec -it $(APP_CONTAINER) php artisan migrate:fresh --seed

init-frontend:
	docker exec -it $(APP_CONTAINER) composer require laravel/breeze --dev
	docker exec -it $(APP_CONTAINER) php artisan breeze:install vue --dark
	docker exec -it $(APP_CONTAINER) composer require inertiajs/inertia-laravel
	docker exec -it $(NODE_CONTAINER) npm install vue @vitejs/plugin-vue
	docker exec -it $(NODE_CONTAINER) npm install
	@echo "Frontend setup complete"

# Full setup (Updated for Node & Inertia)
setup:
	docker compose up -d --build
	@echo "Waiting for containers to initialize..."
	@sleep 10
	docker exec -it $(APP_CONTAINER) composer install
	docker exec -it $(APP_CONTAINER) php artisan key:generate
	@make init-frontend
	@echo "Running migrations and seeding data..."
	@sleep 5
	@make seed
	@echo "Setup complete! Access the app at http://localhost:8080/students"

# Clear cache
clear:
	docker exec -it $(APP_CONTAINER) php artisan optimize:clear

