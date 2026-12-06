<?php

namespace App\Support;

/** Static placeholder data for UI-only pages. Replace with Eloquent later. */
class DemoData
{
    public static function categories(): array
    {
        return [
            ['id' => 1, 'name' => 'Electronics', 'slug' => 'electronics', 'products' => 24],
            ['id' => 2, 'name' => 'Clothing', 'slug' => 'clothing', 'products' => 58],
            ['id' => 3, 'name' => 'Books', 'slug' => 'books', 'products' => 31],
            ['id' => 4, 'name' => 'Home & Kitchen', 'slug' => 'home-kitchen', 'products' => 17],
        ];
    }

    public static function products(): array
    {
        $names = ['Wireless Headphones', 'Smart Watch', 'Cotton T-Shirt', 'Denim Jacket', 'Laravel Handbook', 'PHP Cookbook', 'Coffee Maker', 'Air Fryer'];
        $cats = ['Electronics', 'Electronics', 'Clothing', 'Clothing', 'Books', 'Books', 'Home & Kitchen', 'Home & Kitchen'];
        $out = [];
        foreach ($names as $i => $name) {
            $out[] = [
                'id' => $i + 1,
                'name' => $name,
                'category' => $cats[$i],
                'price' => 19.99 + $i * 15,
                'stock' => 5 + $i * 7,
                'status' => $i % 4 === 3 ? 'Inactive' : 'Active',
                'image' => 'https://picsum.photos/seed/product'.($i + 1).'/400/300',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. High quality '.strtolower($name).' for everyday use.',
            ];
        }

        return $out;
    }

    public static function product(int $id): array
    {
        return collect(self::products())->firstWhere('id', $id) ?? self::products()[0];
    }

    public const ORDER_STEPS = ['Pending', 'Processing', 'Shipped', 'Delivered'];

    public static function orders(): array
    {
        $statuses = ['Delivered', 'Shipped', 'Processing', 'Pending', 'Cancelled'];
        $customers = ['Alice Smith', 'Bob Johnson', 'Carol White', 'David Brown', 'Eve Davis'];
        $out = [];
        foreach ($statuses as $i => $status) {
            $items = collect(self::products())->slice($i, 2)->values()->map(fn ($p, $k) => $p + ['qty' => $k + 1])->all();
            $subtotal = collect($items)->sum(fn ($x) => $x['price'] * $x['qty']);
            $out[] = [
                'id' => 1001 + $i,
                'number' => '#'.(1001 + $i),
                'customer' => $customers[$i],
                'email' => strtolower(explode(' ', $customers[$i])[0]).'@example.com',
                'date' => '2026-12-0'.(5 - $i),
                'status' => $status,
                'payment' => $i === 3 ? 'Unpaid' : 'Paid',
                'items' => $items,
                'subtotal' => $subtotal,
                'shipping' => 5,
                'total' => $subtotal + 5,
                'address' => [
                    'name' => $customers[$i], 'phone' => '+855 12 345 67'.$i,
                    'line' => '#12, Street 271', 'city' => 'Phnom Penh', 'postal' => '12000', 'country' => 'Cambodia',
                ],
            ];
        }

        return $out;
    }

    public static function order(int $id): array
    {
        return collect(self::orders())->firstWhere('id', $id) ?? self::orders()[0];
    }

    public static function statusClass(string $status): string
    {
        return match ($status) {
            'Delivered' => 'bg-green-100 text-green-700',
            'Shipped' => 'bg-blue-100 text-blue-700',
            'Processing' => 'bg-yellow-100 text-yellow-700',
            'Cancelled' => 'bg-red-100 text-red-700',
            default => 'bg-gray-200 text-gray-600',
        };
    }

    public static function coupons(): array
    {
        return [
            ['id' => 1, 'code' => 'WELCOME10', 'type' => 'Percent', 'value' => 10, 'min' => 20, 'used' => 42, 'limit' => 100, 'expires' => '2027-01-31', 'status' => 'Active'],
            ['id' => 2, 'code' => 'SAVE5', 'type' => 'Fixed', 'value' => 5, 'min' => 30, 'used' => 18, 'limit' => 50, 'expires' => '2026-12-31', 'status' => 'Active'],
            ['id' => 3, 'code' => 'BLACKFRIDAY', 'type' => 'Percent', 'value' => 30, 'min' => 0, 'used' => 200, 'limit' => 200, 'expires' => '2026-11-30', 'status' => 'Expired'],
        ];
    }

    public static function reviews(): array
    {
        return [
            ['id' => 1, 'product_id' => 1, 'product' => 'Wireless Headphones', 'user' => 'Alice Smith', 'rating' => 5, 'comment' => 'Great sound and very comfortable.', 'date' => '2026-12-04', 'status' => 'Approved'],
            ['id' => 2, 'product_id' => 1, 'product' => 'Wireless Headphones', 'user' => 'Bob Johnson', 'rating' => 4, 'comment' => 'Good value, battery could be better.', 'date' => '2026-12-02', 'status' => 'Approved'],
            ['id' => 3, 'product_id' => 3, 'product' => 'Cotton T-Shirt', 'user' => 'Carol White', 'rating' => 2, 'comment' => 'Size runs small.', 'date' => '2026-12-01', 'status' => 'Pending'],
            ['id' => 4, 'product_id' => 5, 'product' => 'Laravel Handbook', 'user' => 'David Brown', 'rating' => 5, 'comment' => 'Excellent book for beginners.', 'date' => '2026-11-29', 'status' => 'Pending'],
        ];
    }

    public static function notifications(): array
    {
        return [
            ['id' => 1, 'title' => 'Order #1002 shipped', 'body' => 'Your order is on its way.', 'time' => '2 hours ago', 'read' => false],
            ['id' => 2, 'title' => 'Coupon WELCOME10 available', 'body' => 'Get 10% off your next order.', 'time' => 'Yesterday', 'read' => false],
            ['id' => 3, 'title' => 'Order #1001 delivered', 'body' => 'Thanks for shopping with us. Leave a review!', 'time' => '3 days ago', 'read' => true],
        ];
    }

    public static function adminNotifications(): array
    {
        return [
            ['id' => 1, 'title' => 'New order #1004', 'body' => 'David Brown placed an order of $95.00.', 'time' => '10 minutes ago', 'read' => false],
            ['id' => 2, 'title' => 'Low stock: Wireless Headphones', 'body' => 'Only 5 units left.', 'time' => '1 hour ago', 'read' => false],
            ['id' => 3, 'title' => 'New review pending', 'body' => 'Carol White reviewed Cotton T-Shirt.', 'time' => 'Yesterday', 'read' => true],
        ];
    }
}
