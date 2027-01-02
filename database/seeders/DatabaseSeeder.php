<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => 'Administrator',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe123!')),
                'role' => 'admin',
            ],
        );

        foreach ([
            [
                'name' => 'Iced Uji Matcha Latte',
                'category' => 'minuman',
                'description' => 'Matcha seremonial Kyoto dengan susu oat dingin dan buih lembut tanpa pemanis berlebih.',
                'image_url' => '/images/design/iced-uji-matcha-latte.jpg',
                'price' => '42000.00',
                'stock' => 24,
            ],
            [
                'name' => 'Belgian Dark Choco Iced',
                'category' => 'minuman',
                'description' => 'Cokelat hitam 70% leleh dengan susu segar dingin dan taburan kakao panggang.',
                'image_url' => '/images/design/belgian-dark-choco-iced.jpg',
                'price' => '44000.00',
                'stock' => 18,
            ],
            [
                'name' => 'Basque Burnt Cheesecake',
                'category' => 'dessert',
                'description' => 'Kue keju panggang karamel dengan bagian tengah lembut dan sajian buah beri segar.',
                'image_url' => '/images/design/basque-burnt-cheesecake.jpg',
                'price' => '52000.00',
                'stock' => 9,
            ],
            [
                'name' => 'Matcha Mille Crepe',
                'category' => 'dessert',
                'description' => 'Dua puluh lapisan krep tipis yang dirangkai dengan krim matcha Uji ringan, menghasilkan tekstur lembut dan rasa manis yang seimbang di setiap gigitan.',
                'image_url' => '/images/design/matcha-mille-crepe.jpg',
                'price' => '58000.00',
                'stock' => 6,
            ],
            [
                'name' => 'Roasted Hojicha Oat Latte',
                'category' => 'minuman',
                'description' => 'Teh hijau panggang khas Kyoto dengan aroma karamel dan susu oat.',
                'image_url' => '/images/design/roasted-hojicha-oat-latte.jpg',
                'price' => '40000.00',
                'stock' => 18,
            ],
            [
                'name' => 'Kyoto Yuzu Espresso Tonic',
                'category' => 'minuman',
                'description' => 'Paduan espresso segar, sirup jeruk yuzu asli, dan tonik dingin berkilau.',
                'image_url' => '/images/design/kyoto-yuzu-espresso-tonic.jpg',
                'price' => '46000.00',
                'stock' => 18,
            ],
            [
                'name' => 'Hojicha & Kinako Tiramisu',
                'category' => 'dessert',
                'description' => 'Lapisan mascarpone lembut dengan seduhan hojicha dan taburan kinako.',
                'image_url' => '/images/design/hojicha-kinako-tiramisu.jpg',
                'price' => '54000.00',
                'stock' => 12,
            ],
            [
                'name' => 'Yuzu Honey Lemon Tart',
                'category' => 'dessert',
                'description' => 'Kulit tart renyah isi krim yuzu madu segar dengan meringue panggang.',
                'image_url' => '/images/design/yuzu-honey-lemon-tart.jpg',
                'price' => '50000.00',
                'stock' => 12,
            ],
        ] as $product) {
            $catalogProduct = Product::firstOrCreate(['name' => $product['name']], $product + ['is_active' => true]);
            $legacyImageUrls = [
                'https://lh3.googleusercontent.com/aida/',
                'https://images.pexels.com/photos/5946639/',
                'https://images.pexels.com/photos/302899/',
                'https://images.pexels.com/photos/1126359/',
                'https://images.pexels.com/photos/291528/',
            ];
            $hasLegacyImage = collect($legacyImageUrls)->contains(
                fn (string $prefix): bool => str_starts_with((string) $catalogProduct->image_url, $prefix),
            );

            if (blank($catalogProduct->image_url) || $hasLegacyImage) {
                $catalogProduct->update([
                    'image_url' => $product['image_url'],
                    'description' => $product['description'],
                ]);
            }
        }

        $matchaCrepe = Product::query()->where('name', 'Matcha Mille Crepe')->first();

        if ($matchaCrepe) {
            ProductVariant::query()->firstOrCreate(
                ['product_id' => $matchaCrepe->id, 'name' => '1 Slice'],
                ['price' => '58000.00', 'stock' => $matchaCrepe->stock, 'is_active' => true],
            );
            ProductVariant::query()->firstOrCreate(
                ['product_id' => $matchaCrepe->id, 'name' => 'Whole Cake (6 inch)'],
                ['price' => '390000.00', 'stock' => $matchaCrepe->stock, 'is_active' => true],
            );
        }
    }
}
