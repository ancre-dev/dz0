# Agent Guidelines for DZ0 Management System

## Build/Test Commands
- **Run tests**: `vendor/bin/phpunit` or `php artisan test`
- **Single test**: `vendor/bin/phpunit --filter=TestClassName::testMethodName`
- **Static analysis**: `vendor/bin/phpstan analyse`
- **Code style fix**: `vendor/bin/php-cs-fixer fix`
- **Refactor**: `vendor/bin/rector process`
- **Frontend build**: `pnpm build` (dev: `pnpm dev`)

## Code Style (PHP)
- **PSR-12** standard with Laravel preset
- **Imports**: Ordered alphabetically (const, class, function), no unused imports
- **Arrays**: Short syntax `[]`, trailing commas in multiline
- **Strings**: Single quotes preferred
- **Spacing**: Single space around binary operators, no space before `::`
- **Braces**: Same line for control structures, next line for functions/classes
- **No Yoda conditions**: Use `$var === 'value'` not `'value' === $var`

## Naming & Conventions
- **Models**: Singular PascalCase (`Client`, `Jump`), extend `Model`
- **Controllers**: PascalCase + `Controller` suffix, use namespaces `App\Http\Controllers`
- **Methods**: camelCase, test methods use snake_case
- **Database**: snake_case for tables/columns, migrations timestamped
- **Routes**: kebab-case URLs, resourceful routing where applicable

## Frontend (Vue 2)
- **Components**: PascalCase files in `resources/js/components/`
- **State**: Vuex store in `resources/js/store/`
- **Router**: Vue Router 3 in `resources/js/router.js`
- **UI**: Vuetify 2 components, Material Design Icons

## Error Handling
- Use Laravel exceptions (`ModelNotFoundException`, `ValidationException`)
- Return proper HTTP status codes (404, 422, 500)
- Validate requests using Form Request classes when appropriate

## General
- PHP 8.2+ features allowed (typed properties, constructor promotion, etc.)
- PHPDoc required for complex logic, not for obvious type-hinted methods
- Keep controllers thin, use services/actions for business logic
- Follow Laravel conventions: use Eloquent ORM, migrations, seeders
