# Project container name
APP_CONTAINER=ipais-app

# Start containers
up:
	docker compose up -d --build

# Stop containers
down:
	docker compose down

# Restart containers
restart:
	docker compose down && docker compose up -d --build

# Enter app container
bash:
	docker exec -it $(APP_CONTAINER) bash

# Install dependencies
install:
	docker exec -it $(APP_CONTAINER) composer install

# Generate app key
key:
	docker exec -it $(APP_CONTAINER) php artisan key:generate

# Run migrations
migrate:
	docker exec -it $(APP_CONTAINER) php artisan migrate

# Full setup (first time)
setup:
	docker compose up -d --build
	docker exec -it $(APP_CONTAINER) composer install
	docker exec -it $(APP_CONTAINER) php artisan key:generate
	docker exec -it $(APP_CONTAINER) php artisan migrate:fresh --seed

session:
	docker exec -it $(APP_CONTAINER) php artisan session:table

exec:
	docker exec -it ${APP_CONTAINER} /bin/bash

# Clear cache
clear:
	docker exec -it $(APP_CONTAINER) php artisan optimize:clear
