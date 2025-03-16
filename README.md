# DZ MGMT

## Using nix

To use the shell run
```bash
nix develop
```

Start the mariadb server
```bash
mdb start
```

Stop the mariadb server
```bash
mdb stop
```

Run Laravel database migrations
```bash
php artisan migrate
```

Load a database dump
```bash
mdb console
\u dz0 
\. dump.sql
```

Run Laravel backend 
```bash
php artisan serve
``` 

Run Vue frontend 
```bash
pnpm run dev
```

TODO: Deployment 
Run `php artisan migrate:fresh --seed`



## Cleaning up Laravel and Composer

Clear Laravel caches:
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

Delete Laravel bootstrap cache:
```bash
rm -rf bootstrap/cache/*
```

Remove cached Composer files:
```bash
rm -rf vendor/
composer install
```

Clear Composer cache:
```bash
composer clearcache
```
