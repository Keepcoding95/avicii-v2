# AVICII — DJ booking & promo site

A one-page website for a DJ friend: showcase music, gigs, event clips, and **book via WhatsApp** — no complicated forms or payment system on the site itself.

Built with **Laravel**, **Filament** (admin panel), and a custom neon / “transmission deck” front end.

---

## How this was built (vibecoding)

This project was made with **vibecoding** — iterative, conversation-driven development with **AI assistance in Cursor** (prompt → code → test → refine), not a traditional from-scratch hand-coded build. Features, layout, performance tweaks, admin panel, tests, and fixes were shaped through that workflow until the site was ready to ship.

If you clone the repo, treat the README and comments as the source of truth; the history is “describe what you want, ship what works.”

---

## What we used to create it

### Backend

| Tool | Role |
|------|------|
| **PHP 8.3+** | Server language |
| **Laravel 12** | Routing, MVC, migrations, config, tests |
| **Filament 3** | Admin panel at `/admin` (CRUD for profile, tracks, gigs, etc.) |
| **MySQL** (or SQLite / PostgreSQL) | Database for profile, content, booking calendar data |
| **Eloquent** | Models & relationships (`DjProfile`, `Track`, `GigDate`, …) |

### Frontend (public site)

| Tool | Role |
|------|------|
| **Blade** | HTML templates (`resources/views/dj/`) |
| **Vite 7** | Asset bundling (`npm run dev` / `npm run build`) |
| **Tailwind CSS 4** | Utility styling via `@tailwindcss/vite` |
| **Vanilla JavaScript** | Hero, gallery video deck, booking calendar, WhatsApp form, lite-performance mode (`resources/js/dj.js`) |
| **Custom CSS** | Neon / deck UI (`resources/css/dj.css`) |
| **SoundCloud embeds** | Music section (lazy-loaded iframes) |
| **WhatsApp deep links** | Booking — no server-side form storage |

### Admin & content

| Tool | Role |
|------|------|
| **Filament resources** | Site profile, tracks, gigs, social links, gallery photos, testimonials, blocked dates |
| **Laravel storage (public disk)** | Uploaded images & hero video from admin |
| **Filesystem folder** | Event gallery videos in `storage/app/public/videos/` (outside Filament) |

### Local development

| Tool | Role |
|------|------|
| **Laragon** | Local PHP, MySQL, virtual host (`avicii-v2.test`) |
| **Composer** | PHP dependencies |
| **npm** | Node dependencies & frontend build |
| **PHPUnit** | Automated tests (`php artisan test`) |

### Integrations & extras

- **SoundCloud** — track players  
- **WhatsApp (`wa.me`)** — booking messages  
- **Optional analytics** — Plausible (or similar) via `ANALYTICS_URL` in `.env`  
- **SEO** — sitemap, manifest, Open Graph, JSON-LD  

---

## What visitors see

Single scrolling page with:

| Section | What it does |
|--------|----------------|
| **Hero** | DJ name, tagline, deck-style backdrop, portrait video in the frame |
| **Music** | SoundCloud embeds for tracks |
| **Event gallery** | Short looping clips from live events (click to play full video with sound) |
| **Dates** | Upcoming gigs (venue, city, date) |
| **Channels** | Social links (Instagram, TikTok, YouTube, SoundCloud, Facebook, etc.) |
| **Voices** | Testimonials / quotes from clients |
| **Book** | Calendar of open dates → form → opens **WhatsApp** with a pre-filled message |

Booking does **not** save leads in a database. The visitor sends the message on WhatsApp; you confirm price and availability there.

A **Lite visuals** toggle in the footer helps slower devices (fewer animations).

---

## What the DJ can edit (admin)

Log in at **`/admin`** (Filament).

| In admin | Examples |
|----------|----------|
| **Site profile** | Name, bio, accent colour, avatar, hero video, WhatsApp number, booking text |
| **Tracks** | SoundCloud URLs, featured track |
| **Upcoming dates** | Gigs (also block those days on the booking calendar) |
| **Social links** | Platform URLs |
| **Gallery photos** | Optional still images (separate from event videos) |
| **Testimonials** | Quotes from clients |
| **Blocked dates** | Days that cannot be booked (travel, private events, etc.) |

**Event video clips** for the public gallery are **not** uploaded in admin. Add files to:

```
storage/app/public/videos/
```

Supported: `.mp4`, `.webm`, `.ogg`. They appear automatically on the site.

---

## Tech stack (summary)

- **Backend:** PHP 8.3+, Laravel 12, Filament 3, Eloquent, MySQL/SQLite/PostgreSQL  
- **Frontend:** Blade, Vite 7, Tailwind 4, vanilla JS, custom CSS  
- **Tooling:** Composer, npm, Laragon (local), PHPUnit, Cursor (vibecoding)  
- **Booking:** WhatsApp only — no payment gateway, no lead database  

---

## Local setup (developer)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm install
npm run build
```

Open `APP_URL` (e.g. `http://avicii-v2.test`). Admin: `/admin`.

### First-time admin login

Set in `.env` before seeding (change before production):

```env
ADMIN_EMAIL=admin@dj.local
ADMIN_PASSWORD=password
```

Optional profile seed values:

```env
DJ_SEED_NAME=AVICII
DJ_SEED_SLUG=avicii
DJ_SEED_WHATSAPP=40700000000
```

`DJ_SEED_SLUG` is the primary live profile slug. Only one profile can be published at a time.

---

## Production checklist

1. `APP_ENV=production`, `APP_DEBUG=false`, real `APP_URL`  
2. Strong `ADMIN_PASSWORD` (and do not commit `.env`)  
3. `composer install --no-dev --optimize-autoloader`  
4. `php artisan migrate --force`  
5. `php artisan storage:link`  
6. `npm ci && npm run build`  
7. Upload event videos to `storage/app/public/videos/` on the server  
8. Web server document root → `public/`  

---

## Tests

```bash
php artisan test
```

---

## Notes

- Demo passwords in `.env.example` are for local setup only.  
- Large videos are gitignored; copy them to the server manually.  
- Frontend assets are built to `public/build` (not committed); run `npm run build` after clone or deploy.

---

## License

Private project for personal / client use. Update as needed.
