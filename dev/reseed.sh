#!/usr/bin/env bash

cd /vagrant/

mysql -uhmsdev -phmsdev mailserver -e "DELETE FROM alias"
mysql -uhmsdev -phmsdev mailserver -e "DELETE FROM mailbox"

# artisan can't boot with the doctrine driver until the permissions table exists
export ACL_PERMISSIONS_DRIVER=config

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