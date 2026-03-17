# Changes Made

## 2026-03-15
- Added an Artisan command `app:setup` that runs `migrate`, `db:seed`, and `optimize:clear`.
- Enabled command discovery so commands in `app/Console/Commands` are registered.
- Registered `Admin\Providers\AdminServiceProvider` in `bootstrap/app.php` so `admin::*` Blade components load.
