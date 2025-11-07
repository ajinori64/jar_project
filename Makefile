create-project:
	@make build
	@make up
	@make dummy-create
	@make fresh
build:
	docker compose build
up:
	docker compose up --detach
stop:
	docker compose stop
down:
	docker compose down --remove-orphans
down-v:
	docker compose down --remove-orphans --volumes
restart:
	@make down
	@make up
fresh:
	docker compose exec app php artisan migrate:fresh --seed
dummy-create:
	docker exec -it jar-app bash