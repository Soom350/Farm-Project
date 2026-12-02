<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use App\Models\Order;
use App\Models\OrderDocument;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;

class LegacyImportCommand extends Command
{
    protected $signature = 'legacy:import {--path= : Path to legacy SQLite file}';

    protected $description = 'Import products and blog posts from legacy/data/app.sqlite';

    public function handle(): int
    {
        $path = $this->option('path') ?: base_path('legacy/data/app.sqlite');
        if (! is_file($path)) {
            $this->error('Fichier SQLite introuvable: '.$path);

            return self::FAILURE;
        }

        $pdo = new PDO('sqlite:'.$path, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $this->importProducts($pdo);
        $this->importBlog($pdo);

        $this->info('Import legacy termine.');

        return self::SUCCESS;
    }

    private function importUsers(PDO $pdo): void
    {
        if (! $this->tableExists($pdo, 'users')) {
            return;
        }
        foreach ($pdo->query('SELECT * FROM users') as $row) {
            $password = (string) ($row['password_hash'] ?? $row['password'] ?? '');
            $payload = [
                'full_name' => $row['full_name'] ?? 'User',
                'phone' => $row['phone'] ?? null,
                'company_name' => $row['company_name'] ?? null,
                'locale' => $row['locale'] ?? 'fr-FR',
                'timezone' => $row['timezone'] ?? 'UTC',
                'default_shipping_country' => $row['default_shipping_country'] ?? null,
                'default_shipping_line1' => $row['default_shipping_line1'] ?? null,
                'default_shipping_line2' => $row['default_shipping_line2'] ?? null,
                'default_shipping_city' => $row['default_shipping_city'] ?? null,
                'default_shipping_region' => $row['default_shipping_region'] ?? null,
                'default_shipping_postal_code' => $row['default_shipping_postal_code'] ?? null,
                'default_billing_country' => $row['default_billing_country'] ?? null,
                'default_billing_line1' => $row['default_billing_line1'] ?? null,
                'default_billing_line2' => $row['default_billing_line2'] ?? null,
                'default_billing_city' => $row['default_billing_city'] ?? null,
                'default_billing_region' => $row['default_billing_region'] ?? null,
                'default_billing_postal_code' => $row['default_billing_postal_code'] ?? null,
                'email_verified_at' => $row['email_verified_at'] ?: null,
            ];
            if (! User::query()->where('email', $row['email'])->exists()) {
                $payload['password'] = 'TemporaryImport!1';
            }

            $user = User::query()->updateOrCreate(
                ['email' => $row['email']],
                $payload
            );
            $user->syncAdminFlag((int) ($row['is_admin'] ?? 0) === 1);

            if ($password !== '') {
                DB::table('users')->where('id', $user->id)->update(['password' => $password]);
            }
        }
        $this->info('Users importes.');
    }

    private function importProducts(PDO $pdo): void
    {
        if (! $this->tableExists($pdo, 'products')) {
            return;
        }
        foreach ($pdo->query('SELECT * FROM products') as $row) {
            Product::query()->updateOrCreate(
                ['sku' => $row['sku']],
                [
                    'product_id' => $row['product_id'],
                    'name' => $row['name'],
                    'short_description' => $row['short_description'] ?? null,
                    'description' => $row['description'] ?? null,
                    'price' => strtoupper($row['currency'] ?? 'USD') === 'USD' ? round($row['price'] * 602.13) : $row['price'],
                    'currency' => strtoupper($row['currency'] ?? 'USD') === 'USD' ? 'XOF' : $row['currency'],
                    'unit' => $row['unit'] ?? null,
                    'availability' => $row['availability'] ?? 'in_stock',
                    'stock_qty' => $row['stock_qty'] ?? 0,
                    'category_slugs' => json_decode((string) ($row['category_slugs'] ?? '[]'), true) ?: [],
                    'tags' => json_decode((string) ($row['tags'] ?? '[]'), true) ?: [],
                    'shipping_eligible' => (int) ($row['shipping_eligible'] ?? 1) === 1,
                    'weight_kg' => $row['weight_kg'] ?? null,
                    'image' => $row['image'] ?? null,
                    'specs_json' => json_decode((string) ($row['specs_json'] ?? '[]'), true) ?: [],
                    'compliance_json' => json_decode((string) ($row['compliance_json'] ?? '[]'), true) ?: [],
                    'status' => $row['status'] ?? 'active',
                ]
            );
        }
        $this->info('Produits importes.');
    }

    private function importBlog(PDO $pdo): void
    {
        if (! $this->tableExists($pdo, 'blog_posts')) {
            return;
        }
        foreach ($pdo->query('SELECT * FROM blog_posts') as $row) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'post_id' => $row['post_id'],
                    'title' => $row['title'],
                    'excerpt' => $row['excerpt'] ?? null,
                    'content' => $row['content'] ?? null,
                    'category' => $row['category'] ?? null,
                    'author' => $row['author'] ?? 'Admin',
                    'published_at' => $row['published_at'] ?? null,
                    'read_minutes' => $row['read_minutes'] ?? 1,
                    'views' => $row['views'] ?? 0,
                    'comments' => $row['comments'] ?? 0,
                    'image' => $row['image'] ?? null,
                    'image_alt' => $row['image_alt'] ?? null,
                    'video_url' => $row['video_url'] ?? null,
                    'status' => $row['status'] ?? 'draft',
                ]
            );
        }
        $this->info('Articles importes.');
    }

    private function importOrders(PDO $pdo): void
    {
        if (! $this->tableExists($pdo, 'orders')) {
            return;
        }

        foreach ($pdo->query('SELECT * FROM orders') as $row) {
            $legacyUser = $pdo->prepare('SELECT email FROM users WHERE id = :id');
            $legacyUser->execute([':id' => $row['user_id']]);
            $email = $legacyUser->fetchColumn();
            $user = $email ? User::query()->where('email', $email)->first() : null;
            if (! $user) {
                continue;
            }

            $order = Order::query()->updateOrCreate(
                ['order_ref' => $row['order_ref']],
                [
                    'user_id' => $user->id,
                    'status' => $row['status'],
                    'currency' => $row['currency'],
                    'subtotal' => $row['subtotal'],
                    'shipping' => $row['shipping'],
                    'taxes' => $row['taxes'],
                    'tax_rate' => $row['tax_rate'],
                    'total' => $row['total'],
                    'shipping_country' => $row['shipping_country'],
                    'shipping_line1' => $row['shipping_line1'],
                    'shipping_line2' => $row['shipping_line2'] ?? null,
                    'shipping_city' => $row['shipping_city'],
                    'shipping_region' => $row['shipping_region'] ?? null,
                    'shipping_postal_code' => $row['shipping_postal_code'],
                    'delivery_method' => $row['delivery_method'],
                    'delivery_estimate_days' => $row['delivery_estimate_days'],
                    'payment_method' => $row['payment_method'],
                    'payment_card_last4' => $row['payment_card_last4'] ?? null,
                    'stripe_checkout_session_id' => $row['stripe_checkout_session_id'] ?? null,
                    'stripe_payment_intent_id' => $row['stripe_payment_intent_id'] ?? null,
                ]
            );

            OrderItem::query()->where('order_id', $order->id)->delete();
            $items = $pdo->prepare('SELECT * FROM order_items WHERE order_id = :id');
            $items->execute([':id' => $row['id']]);
            foreach ($items as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'sku' => $item['sku'],
                    'name' => $item['name'],
                    'unit' => $item['unit'] ?? null,
                    'unit_price' => $item['unit_price'],
                    'qty' => $item['qty'],
                    'line_total' => $item['line_total'],
                ]);
            }
        }
        $this->info('Commandes importees.');
    }

    private function tableExists(PDO $pdo, string $table): bool
    {
        $stmt = $pdo->prepare("SELECT name FROM sqlite_master WHERE type='table' AND name = :n");
        $stmt->execute([':n' => $table]);

        return (bool) $stmt->fetchColumn();
    }
}
