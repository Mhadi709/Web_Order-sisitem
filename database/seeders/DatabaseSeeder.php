<?php

namespace Database\Seeders;

use App\Models\Product;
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
                'image_url' => 'https://images.pexels.com/photos/5946639/pexels-photo-5946639.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'price' => '42000.00',
                'stock' => 24,
            ],
            [
                'name' => 'Belgian Dark Choco Iced',
                'category' => 'minuman',
                'description' => 'Cokelat Belgia 70% dengan susu dingin dan rasa cokelat yang kaya.',
                'image_url' => 'https://images.pexels.com/photos/302899/pexels-photo-302899.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'price' => '44000.00',
                'stock' => 18,
            ],
            [
                'name' => 'Basque Burnt Cheesecake',
                'category' => 'dessert',
                'description' => 'Kue keju panggang karamel dengan bagian tengah lembut dan sajian buah beri segar.',
                'image_url' => 'https://images.pexels.com/photos/1126359/pexels-photo-1126359.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'price' => '52000.00',
                'stock' => 16,
            ],
            [
                'name' => 'Matcha Mille Crepe',
                'category' => 'dessert',
                'description' => 'Dua puluh lapisan krep tipis yang dirangkai dengan krim matcha Uji ringan.',
                'image_url' => 'https://images.pexels.com/photos/291528/pexels-photo-291528.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'price' => '58000.00',
                'stock' => 12,
            ],
        ] as $product) {
            $catalogProduct = Product::firstOrCreate(['name' => $product['name']], $product + ['is_active' => true]);

            if (blank($catalogProduct->image_url) || str_starts_with($catalogProduct->image_url, 'https://lh3.googleusercontent.com/aida/')) {
                $catalogProduct->image_url = $product['image_url'];
                $catalogProduct->save();
            }
        }
    }
}
