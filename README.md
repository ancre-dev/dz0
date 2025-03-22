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
use dz0
source dump.sql
```

Run Laravel backend
```bash
php artisan serve
```
Don't forget to add local and/or dev domains to the stateful domains env variable on `config/sanctum.php`

Run Vue frontend
```bash
pnpm run dev
```

## Development tools 

### PHP Language Server
We use PHPactor as our primary language server for PHP development.
> TODO: It is included in Zed, should we add it to the nix flake?

## Code quality

### PHP CS Fixer
We opted for PHP CS Fixer over Laravel Pint to gain full configuration control while still leveraging Pint's optimized ruleset.
```bash
PHP_CS_FIXER_IGNORE_ENV=1 \
vendor/bin/php-cs-fixer fix . \
    --config=.php-cs-fixer.php
```

### Larastan (PHPStan)
```bash
vendor/bin/phpstan analyse \
    --configuration=phpstan.neon \
    --memory-limit=1G
```


## Clean up and troubleshoot

When launching this application, please ensure you access it via: 

**http://127.0.0.1:8000**

Do not use http://localhost:8000 as it may cause authentication issues with Sanctum. This is related to how the domains are configured in `config/sanctum.php`.


Clear Laravel caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

Delete Laravel bootstrap cache
```bash
rm -rf bootstrap/cache/*
```

Remove the Composer dependencies directory
```bash
rm -rf vendor/
```

Clear Composer cache
```bash
composer clearcache
```

Remove the Node dependencies directory
```bash
rm -rf node_modules/
```

## TODO: Deployment
```bash
php artisan migrate:fresh --seed
```

Build the Vue frontend
```bash
pnpm run build
```
