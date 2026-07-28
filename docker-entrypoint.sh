#!/bin/sh

# Запуск cron в фоне
cron

# Запуск основного процесса (php-fpm)
exec "$@"
