# DJ single-page site (Laravel + Filament)

Futuristic one-page DJ site with Filament admin, SoundCloud embeds, filesystem event video gallery, gig dates, testimonials, and WhatsApp booking.

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ (for Vite assets)
- SQLite (default) or MySQL/PostgreSQL

## Quick start (local)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link   # optional; needed for Filament-uploaded images
npm install
npm run build              # or npm run dev while developing
php artisan serve          # or use Laragon / your vhost
```

Open the site at `APP_URL` (e.g. `http://avicii-v2.test`). Admin panel: `/admin`.

### Default admin (change before production)

After seeding, log in with values from `.env`:

- `ADMIN_EMAIL` (default `admin@dj.local`)
- `ADMIN_PASSWORD` (default `password`)

Optional seed overrides in `.env`: `DJ_SEED_NAME`, `DJ_SEED_SLUG`, `DJ_SEED_WHATSAPP`.  
`DJ_SEED_SLUG` is also the **primary live profile** when more than one is published. Only one profile may be published at a time (enforced automatically).  
`php artisan db:seed` is safe to run more than once (idempotent).  
Filament lists (tracks, gigs, etc.) show only the active profile’s rows.  
Update profile name, WhatsApp number, social URLs, and hero video path in Filament before production.

## Event video gallery (filesystem)

Clips on the public site are **not** managed in Filament. Drop `.mp4`, `.webm`, or `.ogg` files into:

```
storage/app/public/videos/
```

They are served at `/media/videos/{filename}` and listed automatically on the homepage. Large files stay out of git (see `.gitignore`); copy them manually on each server.

Hero background video: set `hero_video_path` on the DJ profile (relative to `storage/app/public`, e.g. `videos/cinzica.mp4`) or place a default at `storage/app/public/videos/cinzica.mp4`.

## Filament vs folder

| Content | Where |
|--------|--------|
| Profile, tracks, social links, blocked dates | Filament `/admin` |
| Gallery **photos** (optional) | Filament → stored under `storage/app/public` |
| Gallery **event videos** | `storage/app/public/videos/` only |

## Production deploy

1. Set `APP_ENV=production`, `APP_DEBUG=false`, strong `APP_KEY`, real `APP_URL`.
2. Change `ADMIN_EMAIL` / `ADMIN_PASSWORD`; run `php artisan db:seed` only on first deploy or manage users manually.
3. `composer install --no-dev --optimize-autoloader`
4. `php artisan migrate --force`
5. `php artisan storage:link`
6. `npm ci && npm run build` (assets live in `public/build`, not committed)
7. Upload event videos to `storage/app/public/videos/` on the server.
8. Configure web server document root to `public/`.

Optional: `php artisan config:cache`, `route:cache`, `view:cache`.

## Performance toggle

Visitors on weaker devices get a “lite visuals” mode (fewer effects). A footer toggle stores preference in `localStorage` (`dj-perf-lite`).

## Tests

```bash
php artisan test
```

## License

Proprietary / your choice — update as needed.
