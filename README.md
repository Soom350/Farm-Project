# Timbuktu Farming (Laravel)

Boutique en ligne migrée du PHP procédural vers Laravel 12 + Blade. Le CSS et le JavaScript d’origine sont conservés. L’ancien code reste dans `legacy/` pour référence (il n’est plus servi en HTTP).

## Prérequis

- PHP 8.2+ avec les extensions `pdo_sqlite`, `sqlite3`, `zip`, `mbstring`, `openssl`
- Composer
- Node.js (uniquement si vous reconstruisez les assets Vite de Breeze)

Si `pdo_sqlite` ou `zip` n’apparaissent pas dans `php -m`, activez-les dans `php.ini` ou passez `-d extension=pdo_sqlite -d extension=sqlite3 -d extension=zip`.

## Installation locale

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed
php artisan serve
```

Le site est alors disponible sur `http://localhost:8000`. Le document root Apache/XAMPP doit pointer vers `public/`. Un `.htaccess` à la racine redirige aussi vers `public/` si le vhost est la racine du dépôt.

Si `php artisan serve` affiche « could not find driver » pour SQLite, les extensions `pdo_sqlite` et `sqlite3` ne sont pas chargées par le processus HTTP. Activez-les dans `php.ini`, ou lancez :

```bash
php -d extension=pdo_sqlite -d extension=sqlite3 -S 127.0.0.1:8000 -t public
```

## Compte admin (seeder)

- E-mail : `admin.timbuktufarming@gmail.com`
- Mot de passe (si le compte n’existe pas encore) : `AdminFarm!2026`

## Import des données legacy

Si `legacy/data/app.sqlite` existe :

```bash
php artisan legacy:import
```

Les mots de passe déjà hashés sont copiés tels quels (pas de re-hash).

## Stripe

Renseigner dans `.env` :

- `STRIPE_SECRET_KEY`
- `STRIPE_PUBLISHABLE_KEY`
- `STRIPE_WEBHOOK_SECRET`

Webhook local : `POST /stripe/webhook` (CSRF désactivé sur cette route). En local, le mailer est `log` (lien de vérification dans `storage/logs/laravel.log`).
