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

## Pint (PHP CS Fixer)
```bash
vendor/bin/pint
```

## Larastan (PHPStan)
```bash
vendor/bin/phpstan analyse --memory-limit=1G
```
