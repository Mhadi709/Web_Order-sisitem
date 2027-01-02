<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'category', 'description', 'image_url', 'price', 'stock', 'is_active'])]
class Product extends Model
{
    private const DESIGN_IMAGES = [
        'Iced Uji Matcha Latte' => 'iced-uji-matcha-latte.jpg',
        'Belgian Dark Choco Iced' => 'belgian-dark-choco-iced.jpg',
        'Basque Burnt Cheesecake' => 'basque-burnt-cheesecake.jpg',
        'Matcha Mille Crepe' => 'matcha-mille-crepe.jpg',
        'Roasted Hojicha Oat Latte' => 'roasted-hojicha-oat-latte.jpg',
        'Kyoto Yuzu Espresso Tonic' => 'kyoto-yuzu-espresso-tonic.jpg',
        'Hojicha & Kinako Tiramisu' => 'hojicha-kinako-tiramisu.jpg',
        'Yuzu Honey Lemon Tart' => 'yuzu-honey-lemon-tart.jpg',
    ];

    private const LEGACY_IMAGE_PREFIXES = [
        'https://lh3.googleusercontent.com/aida/',
        'https://images.pexels.com/photos/5946639/',
        'https://images.pexels.com/photos/302899/',
        'https://images.pexels.com/photos/1126359/',
        'https://images.pexels.com/photos/291528/',
    ];

    public function imageSource(): ?string
    {
        if (blank($this->image_url)) {
            return null;
        }

        foreach (self::LEGACY_IMAGE_PREFIXES as $legacyPrefix) {
            if (str_starts_with($this->image_url, $legacyPrefix) && isset(self::DESIGN_IMAGES[$this->name])) {
                return asset('images/design/'.self::DESIGN_IMAGES[$this->name]);
            }
        }

        if (filter_var($this->image_url, FILTER_VALIDATE_URL)) {
            return $this->image_url;
        }

        return asset(ltrim($this->image_url, '/'));
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)
            ->where('is_active', true)
            ->orderBy('price');
    }
}
