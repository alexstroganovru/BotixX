#!/bin/bash

cd ../

# Запуск миграций в правильном порядке
docker-compose exec app php artisan key:generate --force
docker-compose exec app php artisan module:migrate User
docker-compose exec app php artisan migrate --path=/database/migrations/
docker-compose exec app php artisan module:seed User
docker-compose exec app php artisan module:migrate UserTeam --seed
docker-compose exec app php artisan module:migrate Services --seed
docker-compose exec app php artisan module:migrate Task --seed
docker-compose exec app php artisan module:migrate Bot --seed
docker-compose exec app php artisan module:migrate DefaultBot --seed
docker-compose exec app php artisan module:migrate ArtBot --seed
docker-compose exec app php artisan module:migrate BotixxBot --seed
docker-compose exec app php artisan migrate --seed