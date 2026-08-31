# Supabase setup (PHP + PDO)

Ce projet peut maintenant utiliser SQLite **ou** Supabase PostgreSQL via `.env`.

## 1) Pre-requis PHP

- Extension `pdo_pgsql` activee (obligatoire pour Supabase/Postgres).
- Extension `pdo_sqlite` optionnelle (utile si vous gardez un fallback SQLite).

## 2) Configuration `.env`

Copiez `.env.example` vers `.env`, puis configurez:

```env
APP_FRONTEND_ONLY=false
DB_DRIVER=pgsql
DATABASE_URL=postgresql://postgres:<password>@db.<project-ref>.supabase.co:5432/postgres?sslmode=require
```

Alternative (si vous ne voulez pas `DATABASE_URL`):

```env
DB_DRIVER=pgsql
SUPABASE_DB_HOST=db.<project-ref>.supabase.co
SUPABASE_DB_PORT=5432
SUPABASE_DB_NAME=postgres
SUPABASE_DB_USER=postgres
SUPABASE_DB_PASSWORD=<password>
SUPABASE_DB_SSLMODE=require
```

## 3) Initialisation schema

A la premiere connexion, l'application cree automatiquement les tables si elles n'existent pas.

## 4) Donnees existantes SQLite

La bascule de donnees SQLite -> Supabase n'est pas automatisee dans ce commit.
Si vous avez des donnees a migrer, exportez/importez les tables avant de passer en production.
