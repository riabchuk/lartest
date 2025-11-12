refresh: fresh-db seed-db
recreate: remove build up
restart: down up

build:
	vendor/bin/sail build

up:
	vendor/bin/sail up -d

down:
	vendor/bin/sail down --remove-orphans

remove:
	vendor/bin/sail down -v --remove-orphans

artisans:
	vendor/bin/sail artisan $(filter-out $@,$(MAKECMDGOALS))

composer:
	vendor/bin/sail composer $(filter-out $@,$(MAKECMDGOALS))

migrate-db:
	vendor/bin/sail artisan migrate

seed-db:
	vendor/bin/sail artisan db:seed

fresh-db:
	vendor/bin/sail artisan migrate:fresh

npm-install:
	vendor/bin/sail npm install

npm-build:
	vendor/bin/sail npm run build

