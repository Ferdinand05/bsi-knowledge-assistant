# AGENTS.md

## Project
- Laravel 13 app on PHP 8.3; installed stack includes Filament 5, Livewire 4, Laravel AI 0.9, Tailwind 4, Vite 8.
- Default local database in `.env.example` is PostgreSQL: `DB_CONNECTION=pgsql`, `DB_DATABASE=bsi_knowledge_assistant`; tests override to in-memory SQLite via `phpunit.xml`.
- OpenCode MCP is repo-local: `opencode.json` runs `php artisan boost:mcp`; use Laravel Boost tools/docs for Laravel ecosystem work.

## Commands
- Full setup: `composer run setup` (installs Composer deps, creates `.env`, generates key, runs forced migrations, installs npm deps with `--ignore-scripts`, builds assets).
- Dev stack: `composer run dev` starts `php artisan serve`, `php artisan queue:listen --tries=1`, and `npm run dev` via `concurrently`.
- Tests: `composer run test` clears config then runs `php artisan test`.
- Focused test: `php artisan test --filter=Name` or `php artisan test tests/Feature/ExampleTest.php`.
- Frontend assets: `npm run dev` for Vite, `npm run build` for production build.
- PHP style: run `vendor/bin/pint` when changing PHP; no Pint config exists, so default Laravel preset applies.

## Architecture notes
- HTTP routing currently starts in `routes/web.php`; `/` returns `resources/views/welcome.blade.php`.
- Laravel bootstrap uses `bootstrap/app.php`; API-like paths (`api/*`) are configured to render JSON exceptions.
- Filament admin panel provider is `app/Providers/Filament/AdminPanelProvider.php`; panel id/path are both `admin`, and resources/pages/widgets are auto-discovered under `app/Filament/Admin/*`.
- Vite entrypoints are only `resources/css/app.css` and `resources/js/app.js`; CSS uses Tailwind 4 `@import 'tailwindcss'` plus Laravel view sources.
- Laravel AI conversation tables come from `database/migrations/2026_07_16_042602_create_agent_conversations_table.php` and use table names from `config('ai.conversations.tables.*')` with `agent_conversations` defaults.

## Gotchas
- `composer install` triggers `php artisan filament:upgrade` through `post-autoload-dump`; expect Filament side effects during dependency changes.
- `composer run setup` runs real migrations against current `.env` database, not the in-memory test DB.
- Queue/cache/session default to database drivers in `.env.example`; migrations matter before local runtime flows using them.
- Keep generated/build artifacts out of edits unless command output requires them.
