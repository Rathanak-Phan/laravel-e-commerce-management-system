@php
    $icons = ['Dashboard' => 'dashboard', 'Categories' => 'folder', 'Products' => 'cube', 'Orders' => 'clipboard', 'Coupons' => 'ticket', 'Reviews' => 'star', 'Inventory' => 'store', 'Reports' => 'chart', 'Notifications' => 'bell', 'View Shop' => 'globe'];
    $items = [
        ['Dashboard', route('admin.dashboard'), 'admin.dashboard'],
        ['Categories', route('admin.categories.index'), 'admin.categories.*'],
        ['Products', route('admin.products.index'), 'admin.products.*'],
        ['Orders', route('admin.orders.index'), 'admin.orders.*'],
        ['Coupons', route('admin.coupons.index'), 'admin.coupons.*'],
        ['Reviews', route('admin.reviews.index'), 'admin.reviews.*'],
        ['Inventory', route('admin.inventory.index'), 'admin.inventory.*'],
        ['Reports', route('admin.reports.index'), 'admin.reports.*'],
        ['Notifications', route('admin.notifications.index'), 'admin.notifications.*'],
        ['View Shop', route('shop.index'), 'shop.*'],
    ];
@endphp
@foreach ($items as [$label, $url, $pattern])
    <a href="{{ $url }}" class="block px-3 py-2 rounded {{ request()->routeIs($pattern) ? 'bg-gray-800' : 'hover:bg-gray-800' }}"><x-icon :name="$icons[$label] ?? 'dashboard'" />{{ $label }}</a>
@endforeach
