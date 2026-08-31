<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = 'admin.timbuktufarming@gmail.com';
        $admin = User::query()->firstOrNew(['email' => $adminEmail]);
        $admin->full_name = $admin->full_name ?: 'Administrateur';
        $admin->phone = $admin->phone ?: '0000000000';
        $admin->is_admin = true;
        $admin->email_verified_at = $admin->email_verified_at ?? now();
        if (! $admin->exists) {
            $admin->password = 'AdminFarm!2026';
        }
        $admin->save();

        User::query()
            ->where('email', 'admin@timbuktu-farming.test')
            ->update(['is_admin' => false]);

        $this->seedProducts();
        $this->seedPosts();
    }

    private function seedProducts(): void
    {
        if (Product::query()->exists()) {
            return;
        }

        $now = now();
        $items = [
            ['id' => 'p1', 'sku' => 'TF-P1', 'name' => 'Okra (gombo) frais', 'short' => 'Gombo frais, selection premium.', 'desc' => 'Gombo frais issu de cultures selectionnees avec controles qualite.', 'price' => 6.50, 'unit' => 'kg', 'avail' => 'in_stock', 'stock' => 100, 'cats' => ['fresh-produce', 'okra'], 'tags' => ['saison', 'frais'], 'weight' => 1.0, 'image' => 'logo_slide_img/okra-raw.jpg'],
            ['id' => 'p2', 'sku' => 'TF-P2', 'name' => 'Legumes de saison (assortiment)', 'short' => 'Assortiment variable selon la recolte.', 'desc' => 'Assortiment de legumes de saison selon la disponibilite.', 'price' => 24.00, 'unit' => 'lot', 'avail' => 'in_stock', 'stock' => 40, 'cats' => ['fresh-produce'], 'tags' => ['saison'], 'weight' => 5.0, 'image' => 'image/divaris-shirichena-xZqfw-VXnYE-unsplash.jpg'],
            ['id' => 'p3', 'sku' => 'TF-GR-001', 'name' => 'Mil (cereale)', 'short' => 'Mil selectionne, qualite export.', 'desc' => 'Mil alimentaire en lots controles.', 'price' => 3.20, 'unit' => 'kg', 'avail' => 'backorder', 'stock' => 0, 'cats' => ['grains'], 'tags' => ['grain'], 'weight' => 1.0, 'image' => 'logo_slide_img/pexels-pixabay-54082.jpg'],
            ['id' => 'p4', 'sku' => 'TF-P4', 'name' => 'Produit indisponible (exemple)', 'short' => 'Exemple de rupture de stock.', 'desc' => 'Exemple de produit temporairement indisponible.', 'price' => 10.00, 'unit' => 'kg', 'avail' => 'out_of_stock', 'stock' => 0, 'cats' => ['fresh-produce'], 'tags' => [], 'weight' => 1.0, 'image' => 'logo_slide_img/steven-weeks-DUPFowqI6oI-unsplash.jpg'],
            ['id' => 'p5', 'sku' => 'TF-P5', 'name' => 'Mangues (lot)', 'short' => 'Mangues selectionnees pour l\'export.', 'desc' => 'Mangues de saison avec calibration et controle qualite.', 'price' => 18.00, 'unit' => 'lot', 'avail' => 'in_stock', 'stock' => 25, 'cats' => ['fresh-produce'], 'tags' => ['season', 'fresh'], 'weight' => 4.0, 'image' => 'logo_slide_img/megan-thomas-xMh_ww8HN_Q-unsplash.jpg'],
            ['id' => 'p6', 'sku' => 'TF-P6', 'name' => 'Tomates (kg)', 'short' => 'Tomates fraiches, controlees.', 'desc' => 'Tomates triees et controlees avant expedition.', 'price' => 4.80, 'unit' => 'kg', 'avail' => 'in_stock', 'stock' => 60, 'cats' => ['fresh-produce'], 'tags' => ['fresh'], 'weight' => 1.0, 'image' => 'logo_slide_img/pexels-ivan-torres-594557-1374651.jpg'],
            ['id' => 'p7', 'sku' => 'TF-P7', 'name' => 'Melange de cereales (kg)', 'short' => 'Melange de cereales en lot controle.', 'desc' => 'Melange de cereales issu de lots controles.', 'price' => 5.10, 'unit' => 'kg', 'avail' => 'preorder', 'stock' => 0, 'cats' => ['grains'], 'tags' => ['grain'], 'weight' => 1.0, 'image' => 'logo_slide_img/pexels-livier-garcia-645743-1459331.jpg'],
        ];

        foreach ($items as $p) {
            Product::query()->create([
                'product_id' => $p['id'],
                'sku' => $p['sku'],
                'name' => $p['name'],
                'short_description' => $p['short'],
                'description' => $p['desc'],
                'price' => $p['price'],
                'currency' => 'USD',
                'unit' => $p['unit'],
                'availability' => $p['avail'],
                'stock_qty' => $p['stock'],
                'category_slugs' => $p['cats'],
                'tags' => $p['tags'],
                'shipping_eligible' => true,
                'weight_kg' => $p['weight'],
                'image' => $p['image'],
                'specs_json' => ['packaging' => $p['unit']],
                'compliance_json' => ['certifications' => ['Quality Control']],
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function seedPosts(): void
    {
        if (BlogPost::query()->exists()) {
            return;
        }

        $posts = [
            ['id' => 'avocado-season', 'slug' => 'avocado-season-is-here', 'title' => 'Avocado Season is Here', 'category' => 'news', 'image' => 'logo_slide_img/megan-thomas-xMh_ww8HN_Q-unsplash.jpg', 'alt' => 'Fresh avocados on a wooden table'],
            ['id' => 'herb-garden', 'slug' => 'tips-for-your-herb-garden', 'title' => 'Tips For Your Herb Garden', 'category' => 'news', 'image' => 'image/divaris-shirichena-xZqfw-VXnYE-unsplash.jpg', 'alt' => 'Potted herbs in a sunny garden'],
            ['id' => 'pumpkin-soup', 'slug' => 'creamy-pumpkin-soup', 'title' => 'Creamy Pumpkin Soup', 'category' => 'recipes', 'image' => 'logo_slide_img/pexels-pixabay-54082.jpg', 'alt' => 'Creamy pumpkin soup with fresh ingredients'],
            ['id' => 'harvest-tips', 'slug' => 'farm-fresh-harvest-tips', 'title' => 'Farm Fresh Harvest Tips', 'category' => 'news', 'image' => 'logo_slide_img/okra-raw.jpg', 'alt' => 'Fresh okra harvest from the farm', 'read' => 2],
            ['id' => 'community-market', 'slug' => 'community-market-day', 'title' => 'Community Market Day', 'category' => 'events', 'image' => 'logo_slide_img/steven-weeks-DUPFowqI6oI-unsplash.jpg', 'alt' => 'Farmers at a community market', 'date' => '2024-11-08'],
            ['id' => 'seasonal-recipes', 'slug' => 'seasonal-recipes-to-try', 'title' => 'Seasonal Recipes to Try', 'category' => 'recipes', 'image' => 'logo_slide_img/pexels-ivan-torres-594557-1374651.jpg', 'alt' => 'Seasonal vegetables ready to cook', 'read' => 3, 'date' => '2024-11-05'],
        ];

        foreach ($posts as $post) {
            $excerpt = 'Create a blog post subtitle that summarizes your post in a few short, punchy sentences and entices readers to continue.';
            BlogPost::query()->create([
                'post_id' => $post['id'],
                'slug' => $post['slug'],
                'title' => $post['title'],
                'excerpt' => $excerpt,
                'content' => $excerpt,
                'category' => $post['category'],
                'author' => 'Admin',
                'published_at' => $post['date'] ?? '2024-11-13',
                'read_minutes' => $post['read'] ?? 1,
                'image' => $post['image'],
                'image_alt' => $post['alt'],
                'status' => 'published',
            ]);
        }
    }
}
