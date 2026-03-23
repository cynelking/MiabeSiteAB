# WeConnect (Artisan Connect)

Marketplace + rÃ©seau social pour **artisans** et **vendeurs** (Laravel 12 + Sanctum + Blade).

## Publication photo / vidÃ©o

- Endpoint API: `POST /api/v1/posts` (multipart `media` + `caption`)
- Web: page `GET /posts` avec formulaire (artisan/vendor/admin)
- MÃ©dias stockÃ©s sur le disque `public` (`storage/app/public/posts/...`) + URL via `/storage/...`

## Installation locale

1. Copier la config: `.env.example` â†’ `.env`
2. Installer et builder:
   - `composer run setup`
3. Lancer:
   - `composer run dev`

## DÃ©ploiement (checklist)

- Mettre `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://votre-domaine.tld`
- `php artisan migrate --force`
- `php artisan storage:link`
- `php artisan config:cache` (et optionnel: `php artisan route:cache`)
- Build assets: `npm ci && npm run build`

## Notes

- Les routes qui crÃ©ent un post sont limitÃ©es Ã  `artisan`, `vendor` et `admin`.
- Les fichiers uploadÃ©s sont supprimÃ©s automatiquement quand le post est supprimÃ©.

