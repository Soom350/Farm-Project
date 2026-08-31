# Audit de sécurité — Timbuktu Farming

> **Statut :** rapport initial (pré-production)  
> **Date :** 18 juin 2026  
> **Objectif :** check final avant mise en production — corriger les points Critique/Majeur, puis revérifier ce document.

---

## Résumé exécutif

Analyse du code PHP (SQLite/PDO), JavaScript front, admin, checkout, Stripe, uploads et génération PDF.

| Domaine | Verdict |
|---------|---------|
| Logique tarifaire côté serveur | **Partiellement conforme** |
| Secrets / clés API | **Non conforme** |
| Validation serveur (Zero Trust) | **Partiellement conforme** |
| RBAC / authentification admin | **Non conforme si `APP_FRONTEND_ONLY=true`** |
| Injections SQL | **Bon** (requêtes préparées) |
| XSS / CSRF | **Partiel** (XSS DOM panier, CSRF global OK) |
| Uploads | **Risque SVG** |
| Divulgation d'informations | **À corriger** (messages d'exception) |

**Conclusion :** le socle est sain (prix recalculés serveur, PDO préparé), mais l'application **n'est pas prête pour la production** tant que les 4 points Critique ne sont pas corrigés.

---

## Règles architecturales — conformité

### 1. Zéro logique sensible dans le Front-End — Partiellement conforme

**Conforme :**
- Le checkout recalcule tout côté serveur via `checkout_compute_totals()` → `cart_totals()` → `catalog_product_by_sku()` (prix DB).
- `cart_sync.php` n'accepte que `{ id, qty }` ; aucun prix n'est envoyé par le client.
- Les montants insérés en base viennent du calcul serveur, pas du POST.

**Non conforme / risque :**
- `script.js` calcule `getCartTotal()` pour l'affichage (UX acceptable), mais les prix viennent des attributs HTML `data-price` — modifiables localement (impact visuel seulement si le serveur reste autoritaire).
- **Produits inactifs** (`status = inactive`) restent ajoutables au panier : `catalog_product_by_id()` / `catalog_product_by_sku()` ne filtrent pas le statut catalogue.

**Fichiers concernés :** `checkout.php`, `lib_checkout.php`, `lib_cart.php`, `cart_sync.php`, `script.js`, `lib_catalog.php`

---

### 2. Zéro fuite de secrets — Non conforme

**Conforme :**
- `STRIPE_SECRET_KEY` reste côté serveur (`plugins/stripe/lib_stripe.php` via `.env`).
- Aucune clé secrète Stripe injectée dans le HTML/JS repéré.

**Non conforme :**
- Clé Stripe **publishable test réelle** committée dans `.env.example` (ligne commentée).
- Fichiers sensibles (`data/app.sqlite`, `data/mail.log`, `data/uploads/`) sans protection Apache globale sur `data/` (seul `data/documents/` est protégé).

**Fichiers concernés :** `.env.example`, `.gitignore`, `lib_db.php`, `data/`

---

### 3. Validation stricte côté serveur — Partiellement conforme

**Conforme :**
- Checkout : validation email, adresses, pays (whitelist), méthode livraison, paiement, CSRF.
- Admin : statuts commande whitelistés dans `admin_order_update_status()`.
- Auth : politique mot de passe, rate-limit login.

**Lacunes :**
- TVA B2B : `vat_id` non validé (réduction à 0 % sur simple checkbox).
- Stock : contournement dans `cart_sync.php` quand `stock_qty = 0`.
- Images produit : chemin `image` non validé via `media_is_allowed_path()` à la sauvegarde.
- Pas de décrément atomique du stock à la commande.

**Fichiers concernés :** `lib_checkout.php`, `cart_sync.php`, `lib_catalog.php`, `checkout.php`

---

### 4. RBAC / contrôle d'accès — Non conforme en production si mal configuré

**Conforme (mode normal `APP_FRONTEND_ONLY = false`) :**
- Admin basé sur `users.is_admin`.
- Commandes client : `order_get_for_user_by_ref()` (scoping user).
- PDF : `documents_user_can_access_order()` (admin ou propriétaire).
- Webhook Stripe : signature HMAC vérifiée.

**Critique :**
- `APP_FRONTEND_ONLY = true` (défaut actuel) **désactive toute l'auth admin** : `auth_is_admin()` → `true`, `admin_require_access()` → no-op.

**Fichiers concernés :** `lib_bootstrap.php`, `lib_admin.php`, `lib_documents.php`, `api/generate_docs.php`

---

## Vulnérabilités — CRITIQUE

### C-01 — Bypass RBAC total via `APP_FRONTEND_ONLY`

| | |
|---|---|
| **Fichiers** | `lib_bootstrap.php`, `lib_admin.php`, `lib_documents.php` |
| **Risque** | En production avec le flag à `true`, accès à `/admin/*` et `/api/generate_docs.php` sans login. |
| **Statut check final** | [ ] Corrigé |

**Correction recommandée :**

```php
// lib_bootstrap.php — production
if (!defined('APP_FRONTEND_ONLY')) {
    define('APP_FRONTEND_ONLY', (bool)(app_env('APP_FRONTEND_ONLY', 'false') === 'true'));
}

// lib_admin.php — NE JAMAIS bypasser RBAC
function auth_is_admin(?array $user = null): bool
{
    $user = $user ?? auth_user();
    if (!$user) return false;
    return (int)($user['is_admin'] ?? 0) === 1;
}

function admin_require_access(string $next): void
{
    if (!auth_is_logged_in()) {
        redirect(url_with_params(app_url('auth/login.php'), ['next' => $next]));
    }
    if (!auth_is_admin()) {
        http_response_code(403);
        exit('Acces admin refuse.');
    }
}
```

Séparer un flag `APP_DEMO_UI` si des bannières design sont nécessaires sans casser la sécurité.

---

### C-02 — Paiement « paid » sans PSP (fraude totale)

| | |
|---|---|
| **Fichier** | `checkout.php` (L152-154) |
| **Risque** | Sans Stripe actif, 4 chiffres de carte suffisent → commande payée, panier vidé, email envoyé. |
| **Statut check final** | [ ] Corrigé |

**Code actuel :**

```php
if ($pm === 'bank_transfer' || $useStripe) $status = 'pending_payment';
if (($pm === 'card' || $pm === 'wallet') && !$useStripe) $status = 'paid';
```

**Correction recommandée :**

```php
if (!$stripeActive && in_array($pm, ['card', 'wallet'], true)) {
    $errors['payment_method'] = 'Paiement carte indisponible. Configurez Stripe.';
}
// Ne jamais marquer "paid" sans confirmation Stripe/webhook
$status = $useStripe ? 'pending_payment' : ($pm === 'bank_transfer' ? 'pending_payment' : 'processing');
```

---

### C-03 — Exposition du dossier `data/` (SQLite, logs, uploads)

| | |
|---|---|
| **Fichier** | `lib_db.php` — DB dans `data/app.sqlite` |
| **Risque** | Téléchargement direct de la base, de `mail.log` (tokens reset), des uploads. |
| **Statut check final** | [ ] Corrigé |

**Correction recommandée :** créer `data/.htaccess` :

```apache
Options -Indexes
<IfModule mod_authz_core.c>
    Require all denied
</IfModule>
<IfModule !mod_authz_core.c>
    Deny from all
</IfModule>
```

Idéal : placer `data/` **hors** `DOCUMENT_ROOT`.

---

### C-04 — Clé Stripe exposée dans le dépôt

| | |
|---|---|
| **Fichier** | `.env.example` L5 |
| **Risque** | Fuite de credential Stripe ; réutilisation / énumération du compte. |
| **Statut check final** | [ ] Corrigé |

**Action :** supprimer la clé commentée, remplacer par `pk_test_REPLACE_ME`, **révoquer la clé** dans le dashboard Stripe, vérifier l'historique git si déjà poussée.

---

## Vulnérabilités — MAJEUR

### M-01 — XSS DOM via `innerHTML` (panier)

| | |
|---|---|
| **Fichier** | `script.js` (L669-675) |
| **Risque** | Nom produit malveillant (via admin) → injection via `innerHTML` après décodage `getAttribute`. |
| **Statut check final** | [ ] Corrigé |

**Correction :** remplacer `innerHTML` par `textContent` / `createElement` ; valider les URLs image côté serveur.

---

### M-02 — Upload SVG → XSS stockée

| | |
|---|---|
| **Fichier** | `lib_media.php` |
| **Risque** | SVG avec `<script>` servi au navigateur. |
| **Statut check final** | [ ] Corrigé |

**Correction :** retirer `svg` des extensions autorisées ; ajouter validation MIME via `finfo`.

---

### M-03 — Contournement stock dans `cart_sync.php`

| | |
|---|---|
| **Fichier** | `cart_sync.php` (L46-51) |
| **Risque** | Si `stock_qty = 0`, la quantité client n'est pas rejetée. |
| **Statut check final** | [ ] Corrigé |

**Correction :**

```php
if ($p['availability'] === 'in_stock') {
    $max = max(0, (int)$p['stock_qty']);
    if ($max <= 0) continue;
}
$qty = min($qty, $max);
```

---

### M-04 — Fraude TVA (VAT ID non vérifié)

| | |
|---|---|
| **Fichier** | `lib_checkout.php` (L71-73) |
| **Risque** | B2B + VAT arbitraire → `tax_rate = 0` pour FR/DE. |
| **Statut check final** | [ ] Corrigé |

**Correction :** validation VIES EU avant application 0 %.

---

### M-05 — Stripe : montant payé non vérifié

| | |
|---|---|
| **Fichier** | `plugins/stripe/lib_stripe.php` — `stripe_mark_order_paid()` |
| **Risque** | Commande marquée `paid` sans comparer `amount_total` Stripe vs `orders.total`. |
| **Statut check final** | [ ] Corrigé |

**Correction :** comparer `(int)$session['amount_total']` avec `(int)round($order['total'] * 100)`.

---

### M-06 — Produits inactifs commandables

| | |
|---|---|
| **Fichier** | `lib_catalog.php` — `catalog_product_by_sku()` / `catalog_product_by_id()` |
| **Risque** | Produit masqué (`inactive`) reste dans le panier et au checkout. |
| **Statut check final** | [ ] Corrigé |

**Correction :**

```php
$stmt = db()->prepare("SELECT * FROM products WHERE sku = :sku AND status = 'active' LIMIT 1");
```

---

### M-07 — Pas de décrément stock atomique

| | |
|---|---|
| **Fichier** | `checkout.php` |
| **Risque** | Survente sur stock limité. |
| **Statut check final** | [ ] Corrigé |

**Correction :** transaction avec `UPDATE ... WHERE stock_qty >= :qty`.

---

### M-08 — Open redirect partiel (`safe_next_url`)

| | |
|---|---|
| **Fichier** | `lib_bootstrap.php` (L189-197) |
| **Risque** | Chemins avec `..` ou schémas exotiques. |
| **Statut check final** | [ ] Corrigé |

**Correction :** rejeter `..`, `\0`, schémas ; whitelist de caractères autorisés.

---

### M-09 — Divulgation d'informations (exceptions)

| | |
|---|---|
| **Fichiers** | `api/generate_docs.php`, `lib_documents.php` |
| **Risque** | `$e->getMessage()` renvoyé au client (chemins serveur, détails lib). |
| **Statut check final** | [ ] Corrigé |

**Correction :** `error_log()` côté serveur ; message générique au client ; `display_errors=Off` en prod.

---

## Vulnérabilités — MINEUR

| ID | Sujet | Fichier | Statut |
|----|-------|---------|--------|
| m-01 | Cookie `secure` conditionnel ; pas de `session_destroy()` au timeout | `lib_bootstrap.php` | [ ] |
| m-02 | CSRF token unique non rotatif | `lib_bootstrap.php` | [ ] |
| m-03 | Tokens reset/vérification dans `data/mail.log` | `lib_mail.php` | [ ] |
| m-04 | Chemin image produit non validé à l'enregistrement | `lib_catalog.php` | [ ] |
| m-05 | Vidéo blog MP4 : URL externe arbitraire | `lib_blog.php` | [ ] |
| m-06 | `cart_sync.php` sans authentification (CSRF seulement) | `cart_sync.php` | [ ] |

---

## Points positifs (à conserver)

| Domaine | Évaluation |
|---------|------------|
| **SQL injection** | PDO + requêtes préparées ; pas de concaténation user directe repérée |
| **Prix checkout** | Recalcul serveur depuis DB — conforme à la règle n°1 |
| **CSRF** | `require_csrf()` sur checkout, admin, cart, API docs |
| **XSS PHP** | `h()` systématique dans les templates |
| **Auth** | `password_hash`, rate-limit login, tokens SHA-256, régénération session au login |
| **IDOR commandes** | Scoping par `user_id` côté client |
| **Webhook Stripe** | HMAC + fenêtre 5 min |
| **PDF download** | Auth + anti path traversal (`..` interdit) |
| **Blog embed** | YouTube/Vimeo whitelistés, IDs échappés |

---

## Plan de remédiation

| Priorité | Actions | Cible |
|----------|---------|-------|
| **J0 — Bloquant prod** | C-01, C-02, C-03, C-04 | Avant tout déploiement |
| **J+7 — Avant prod** | M-01 à M-09 | Avant ouverture clients |
| **Durcissement** | m-01 à m-06 | Post-lancement |

---

## Checklist check final (à cocher avant mise en production)

### Configuration

- [ ] `APP_FRONTEND_ONLY = false` (via `.env` ou `lib_bootstrap.php`)
- [ ] `.env` présent, **non** committé, clés Stripe live/test correctes
- [ ] `.env.example` sans vraies clés
- [ ] `display_errors=Off`, `log_errors=On` (php.ini / serveur)
- [ ] HTTPS activé ; cookie session `secure=true`

### Accès & auth

- [ ] Admin inaccessible sans login + `is_admin = 1`
- [ ] Comptes admin avec mots de passe forts
- [ ] Open redirect : tester `?next=https://evil.com` et `?next=//evil.com`

### Paiement

- [ ] Carte/wallet **refusés** si Stripe inactif
- [ ] Commande `paid` **uniquement** via webhook Stripe validé
- [ ] Montant Stripe = montant commande DB

### Données & fichiers

- [ ] `data/` inaccessible via URL (`403` ou hors webroot)
- [ ] Upload : pas de SVG ; MIME vérifié
- [ ] `data/mail.log` inaccessible

### Métier

- [ ] Stock : impossible d'ajouter qty > stock ou stock = 0
- [ ] Produits `inactive` non commandables
- [ ] Stock décrémenté à la commande (transaction)
- [ ] TVA B2B validée (VIES) ou TVA appliquée par défaut

### Front & API

- [ ] Panier : pas de XSS via noms produits (`textContent`, pas `innerHTML`)
- [ ] Erreurs API : messages génériques (pas de stack/chemins)
- [ ] CSRF testé sur checkout, admin, cart_sync

### Tests manuels suggérés

1. Tenter `/data/app.sqlite` dans le navigateur → doit échouer
2. Checkout sans Stripe + carte → doit refuser ou rester `pending_payment`
3. Accéder `/admin/` sans session → redirect login ou 403
4. Commande d'un autre user via `order.php?order=...` → 403/404
5. Upload fichier `.svg` avec script → refusé
6. Produit inactive → non ajoutable au panier

---

## Historique des revues

| Date | Type | Notes |
|------|------|-------|
| 2026-06-18 | Audit initial | Rapport pré-production — site en cours de finalisation |
| | Check final | *À compléter après corrections* |

---

## Références fichiers clés

| Zone | Fichiers |
|------|----------|
| Bootstrap / session / CSRF | `lib_bootstrap.php` |
| Auth | `lib_auth.php` |
| Admin / RBAC | `lib_admin.php` |
| Checkout / totaux | `checkout.php`, `lib_checkout.php` |
| Panier | `lib_cart.php`, `cart_sync.php`, `script.js` |
| Catalogue | `lib_catalog.php` |
| Stripe | `plugins/stripe/lib_stripe.php`, `stripe-webhook.php` |
| Uploads | `lib_media.php`, `admin/media.php` |
| Documents PDF | `lib_documents.php`, `download_doc.php`, `api/generate_docs.php` |
| Config secrets | `.env`, `.env.example`, `lib_config.php` |
