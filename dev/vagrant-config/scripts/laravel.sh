#!/usr/bin/env bash

echo " "
echo "LARAVEL"
echo " "

# sort out Laravel environment

if [ ! -e /vagrant/.env ]; then
    cp /vagrant/.env.example /vagrant/.env
fi

cd /vagrant

# check we have the submodule
git submodule update --init

# artisan can't boot with the doctrine driver until the permissions table exists
export ACL_PERMISSIONS_DRIVER=config

composer install --no-progress

# Set up DB
php artisan key:generate
php artisan migrate:fresh
php artisan doctrine:migrations:migrate -n

unset ACL_PERMISSIONS_DRIVER

php artisan hms:database:refresh-views
php artisan hms:database:refresh-procedures
php artisan permissions:defaults
php artisan meta:sync
php artisan db:seed
php artisan passport:keys
php artisan passport:client --personal --no-interaction
php artisan ziggy:generate

# Setup task scheduler cron
line="* * * * * php /vagrant/artisan schedule:run >> /dev/null 2>&1"
(crontab -u vagrant -l 2>/dev/null; echo "$line" ) | crontab -u vagrant -
