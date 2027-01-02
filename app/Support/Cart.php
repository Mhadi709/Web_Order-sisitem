<?php

namespace App\Support;

class Cart
{
    /**
     * @return array<int, array{line_key: string, product_id: int, quantity: int, variant_id: ?int, sugar_level: string, order_note: string}>
     */
    public static function items(array $cart): array
    {
        $items = [];

        foreach ($cart as $key => $value) {
            if (is_array($value)) {
                $productId = filter_var($value['product_id'] ?? (is_numeric($key) ? $key : null), FILTER_VALIDATE_INT);
                $quantity = filter_var($value['quantity'] ?? null, FILTER_VALIDATE_INT);
                $variantId = isset($value['variant_id']) && $value['variant_id'] !== ''
                    ? filter_var($value['variant_id'], FILTER_VALIDATE_INT)
                    : null;
                $sugarLevel = $value['sugar_level'] ?? 'normal';
                $orderNote = $value['order_note'] ?? '';
            } elseif (is_numeric($key) && is_numeric($value)) {
                $productId = filter_var($key, FILTER_VALIDATE_INT);
                $quantity = filter_var($value, FILTER_VALIDATE_INT);
                $variantId = null;
                $sugarLevel = 'normal';
                $orderNote = '';
            } else {
                continue;
            }

            if (! $productId || ! $quantity || $quantity < 1 || ($variantId !== null && ! $variantId)) {
                continue;
            }

            $items[] = [
                'line_key' => (string) $key,
                'product_id' => $productId,
                'quantity' => $quantity,
                'variant_id' => $variantId,
                'sugar_level' => in_array($sugarLevel, ['normal', 'less', 'none'], true) ? $sugarLevel : 'normal',
                'order_note' => is_string($orderNote) ? trim($orderNote) : '',
            ];
        }

        return $items;
    }

    public static function lineKey(int $productId, ?int $variantId, string $sugarLevel, string $orderNote): string
    {
        return $productId.':'.($variantId ?? 'base').':'.$sugarLevel.':'.sha1(trim($orderNote));
    }

    public static function normalize(array $cart): array
    {
        $normalized = [];

        foreach (self::items($cart) as $item) {
            $key = self::lineKey($item['product_id'], $item['variant_id'], $item['sugar_level'], $item['order_note']);

            if (isset($normalized[$key])) {
                $normalized[$key]['quantity'] += $item['quantity'];

                continue;
            }

            $normalized[$key] = self::sessionValue($item);
        }

        return $normalized;
    }

    public static function sessionValue(array $item): array
    {
        return [
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'variant_id' => $item['variant_id'],
            'sugar_level' => $item['sugar_level'],
            'order_note' => $item['order_note'],
        ];
    }

    public static function totalQuantity(array $cart): int
    {
        return array_sum(array_column(self::items($cart), 'quantity'));
    }

    public static function quantityForProduct(array $cart, int $productId): int
    {
        return array_sum(array_map(
            fn (array $item): int => $item['product_id'] === $productId ? $item['quantity'] : 0,
            self::items($cart),
        ));
    }

    public static function quantityForVariant(array $cart, int $variantId): int
    {
        return array_sum(array_map(
            fn (array $item): int => $item['variant_id'] === $variantId ? $item['quantity'] : 0,
            self::items($cart),
        ));
    }
}
