#!/bin/bash

cd ../

# Запуск миграций в правильном порядке
docker-compose exec botixx_app php artisan key:generate --force
docker-compose exec botixx_app php artisan module:migrate User
docker-compose exec botixx_app php artisan migrate --path=/database/migrations/
docker-compose exec botixx_app php artisan module:seed User
docker-compose exec botixx_app php artisan module:migrate UserTeam --seed
docker-compose exec botixx_app php artisan module:migrate Services --seed
docker-compose exec botixx_app php artisan module:migrate Task --seed
docker-compose exec botixx_app php artisan migrate --seed