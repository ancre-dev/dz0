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

## TODO: Deployment
```bash
php artisan migrate:fresh --seed
```

Build the Vue frontend
```bash
pnpm run build
```
