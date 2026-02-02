up:
	docker compose up -d

down:
	docker compose down

bash:
	docker compose exec -it php bash

composer/install:
	docker compose exec php composer install

migrations:
	docker compose exec php php bin/console doctrine:database:create --if-not-exists
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

test:
	docker compose exec php php bin/console doctrine:database:create --env=test --if-not-exists
	docker compose exec php php bin/console doctrine:migrations:migrate --env=test --no-interaction
	docker compose exec php php bin/phpunit

cache/clear:
	docker compose exec php php bin/console cache:clear

up/clean:
	make up
	make composer/install
	make migrations

test:
	docker compose exec php php bin/phpunit
