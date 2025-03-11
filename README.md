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

Load a database dump
```bash
mdb console
\u dz0 \. dump.sql
```

Run Laravel backend 
```bash
php artisan serve
``` 

Run Vue frontend 
```bash
pnpm run dev
```

Run Laravel database migrations
```bash
php artisan migrate
```

TODO: Deployment 
Run `php artisan migrate:fresh --seed`
