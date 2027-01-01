#!/usr/bin/env bash

cd /vagrant/

mysql -uhmsdev -phmsdev mailserver -e "DELETE FROM alias"
mysql -uhmsdev -phmsdev mailserver -e "DELETE FROM mailbox"

php artisan migrate:fresh
php artisan doctrine:migrations:migrate -n
php artisan hms:database:refresh-views
php artisan hms:database:refresh-procedures
php artisan permissions:defaults
php artisan meta:sync
php artisan db:seed
php artisan passport:keys
php artisan passport:client --personal --no-interaction