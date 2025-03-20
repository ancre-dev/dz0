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



## Code quality

### PHP CS Fixer
We opted for PHP CS Fixer instead of Laravel Pint (just a wrapper) for greater flexibility while keeping Pint's ruleset.

```bash
PHP_CS_FIXER_IGNORE_ENV=1 vendor/bin/php-cs-fixer fix . --config=.php-cs-fixer.php
```


### Larastan (PHPStan)
```bash
vendor/bin/phpstan analyse --memory-limit=1G
```
