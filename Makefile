php:
	@php artisan serve

watch:
	npm run dev

fresh:
	php artisan migrate:fresh --seed

seed:
	php artisan db:seed

tinker:
	php artisan tinker

cache-clear:
	php artisan cache:clear
	php artisan config:clear
	php artisan route:clear
	php artisan view:clear

optimize:
	php artisan config:cache
	php artisan route:cache
	php artisan view:cache

test:
	php artisan test

pint:
	./vendor/bin/pint

ide-helper:
	php artisan ide-helper:generate
	php artisan ide-helper:models
	php artisan ide-helper:meta

install:
	composer install
	npm install
	cp .env.example .env
	php artisan key:generate
	php artisan migrate:fresh --seed
	npm run build

.PHONY: php watch fresh seed tinker cache-clear optimize test pint ide-helper install
