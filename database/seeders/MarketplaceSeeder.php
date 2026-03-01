<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Offer;
use App\Models\Unit;
use Illuminate\Support\Str;

class MarketplaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 0. Units
        $units = [
            ['name' => 'Kilogram', 'short_code' => 'KG'],
            ['name' => 'Bundle', 'short_code' => 'BNDL'],
            ['name' => 'Dozen', 'short_code' => 'DZN'],
            ['name' => 'Liter', 'short_code' => 'LTR'],
            ['name' => 'Piece', 'short_code' => 'PCS'],
        ];

        foreach ($units as $u) {
            Unit::updateOrCreate(['short_code' => $u['short_code']], $u);
        }

        $allUnits = Unit::all();

        // 1. Categories
        $categories = [
            ['name' => 'Fresh Fruits', 'icon' => 'fa-apple-whole'],
            ['name' => 'Organic Vegetables', 'icon' => 'fa-carrot'],
            ['name' => 'Farm Grains', 'icon' => 'fa-wheat-awn'],
            ['name' => 'Dairy & Eggs', 'icon' => 'fa-cow'],
            ['name' => 'Natural Seeds', 'icon' => 'fa-seedling'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'icon' => $cat['icon'],
                ]
            );
        }

        $allCategories = Category::all();

        // 2. Customers (Farmers & Buyers)
        $customers = [
            ['name' => 'John Farmer', 'type' => 'farmer', 'status' => 'pending', 'email' => 'john@farm.com', 'phone' => '1234567890', 'address' => 'Green Valley Farm, Highland', 'total_spent' => 1250.50],
            ['name' => 'Sarah Miller', 'type' => 'customer', 'status' => 'approved', 'email' => 'sarah@market.com', 'phone' => '0987654321', 'address' => 'Oak Ridge Lane, Riverside', 'total_spent' => 450.00],
            ['name' => 'Robert Green', 'type' => 'farmer', 'status' => 'approved', 'email' => 'robert@organic.com', 'phone' => '5551234444', 'address' => 'Sunrise Acres, Valley View', 'total_spent' => 2800.75],
            ['name' => 'Emily Wheat', 'type' => 'customer', 'status' => 'approved', 'email' => 'emily@grains.com', 'phone' => '4443332222', 'address' => 'Golden Fields, Plains City', 'total_spent' => 120.00],
            ['name' => 'Michael Dairy', 'type' => 'farmer', 'status' => 'blocked', 'email' => 'mike@cows.com', 'phone' => '1112223333', 'address' => 'Blueberry Hill Dairy', 'total_spent' => 3400.00],
        ];

        foreach ($customers as $cust) {
            Customer::updateOrCreate(
                ['email' => $cust['email']],
                $cust
            );
        }

        $allCustomers = Customer::all();

        // 3. Products
        $products = [
            ['name' => 'Organic Honey', 'price' => 15.50, 'stock' => 45, 'cat_index' => 4, 'status' => 'active'],
            ['name' => 'Red Apples', 'price' => 3.20, 'stock' => 150, 'cat_index' => 0, 'status' => 'active'],
            ['name' => 'Whole Milk', 'price' => 2.50, 'stock' => 80, 'cat_index' => 3, 'status' => 'active'],
            ['name' => 'Fresh Spinach', 'price' => 1.80, 'stock' => 60, 'cat_index' => 1, 'status' => 'pending'],
            ['name' => 'Yellow Corn', 'price' => 0.90, 'stock' => 200, 'cat_index' => 2, 'status' => 'active'],
            ['name' => 'Wild Mushrooms', 'price' => 12.00, 'stock' => 15, 'cat_index' => 1, 'status' => 'rejected'],
        ];

        foreach ($products as $p) {
            $cat = $allCategories[$p['cat_index']];
            $slug = Str::slug($p['name']);
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $p['name'],
                    'price' => $p['price'],
                    'description' => 'Premium ' . strtolower($p['name']) . ' harvested directly from local farms.',
                    'stock' => $p['stock'],
                    'category_id' => $cat->id,
                    'unit_id' => $allUnits->random()->id,
                    'status' => $p['status'],
                ]
            );
        }

        // 4. Orders
        $statuses = ['new', 'processing', 'delivered', 'cancelled'];
        $allProducts = Product::all();
        
        for ($i = 0; $i < 15; $i++) {
            $customer = $allCustomers->random();
            $status = $statuses[array_rand($statuses)];
            
            $order = Order::create([
                'customer_id' => $customer->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'total_price' => 0, // Will update after adding items
                'status' => $status,
                'created_at' => now()->subDays(rand(1, 30)),
            ]);

            $total = 0;
            $itemsCount = rand(2, 4);
            $orderProducts = $allProducts->random($itemsCount);

            foreach ($orderProducts as $product) {
                $qty = rand(1, 5);
                $price = $product->price;
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $price
                ]);
                $total += ($price * $qty);
            }

            $order->update(['total_price' => $total]);
        }

        // Create some orders for Today to show the metric
        for ($i = 0; $i < 5; $i++) {
            $customer = $allCustomers->random();
            $order = Order::create([
                'customer_id' => $customer->id,
                'order_number' => 'ORD-TODAY-' . strtoupper(Str::random(4)),
                'total_price' => 0,
                'status' => 'new',
                'created_at' => now(),
            ]);

            $total = 0;
            $itemsCount = rand(2, 3);
            $orderProducts = $allProducts->random($itemsCount);

            foreach ($orderProducts as $product) {
                $qty = rand(1, 4);
                $price = $product->price;
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $price
                ]);
                $total += ($price * $qty);
            }
            $order->update(['total_price' => $total]);
        }

        // 5. Offers
        $offers = [
            ['title' => 'Harvest Season Discount', 'discount' => 15.0, 'days' => 30],
            ['title' => 'Bulk Grain Promo', 'discount' => 25.0, 'days' => 15],
            ['title' => 'Fresh Fruit Weekend', 'discount' => 10.0, 'days' => 3],
        ];

        foreach ($offers as $off) {
            Offer::create([
                'title' => $off['title'],
                'discount_percentage' => $off['discount'],
                'expiry_date' => now()->addDays($off['days']),
                'status' => 'active',
            ]);
        }

        // 6. Delivery Partners
        $partners = [
            ['name' => 'Speedy Sam', 'phone' => '111-222-3333', 'vehicle_type' => 'Bike', 'vehicle_number' => 'BK-101'],
            ['name' => 'Reliable Rick', 'phone' => '444-555-6666', 'vehicle_type' => 'Van', 'vehicle_number' => 'VN-202'],
            ['name' => 'Trucker Tom', 'phone' => '777-888-9999', 'vehicle_type' => 'Truck', 'vehicle_number' => 'TR-303'],
        ];

        foreach ($partners as $p) {
            \App\Models\DeliveryPartner::updateOrCreate(['phone' => $p['phone']], $p);
        }

        $allPartners = \App\Models\DeliveryPartner::all();
        $ordersToAssign = Order::where('status', 'processing')->take(5)->get();
        foreach ($ordersToAssign as $order) {
            $order->update([
                'delivery_partner_id' => $allPartners->random()->id,
                'delivery_status' => ['assigned', 'in_transit', 'delayed'][rand(0, 2)]
            ]);
        }

        // 7. Site Settings
        $siteSettings = [
            'site_name' => 'Farmer Marketplace',
            'site_logo' => '',
            'contact_email' => 'support@farmer.com',
            'contact_phone' => '+1 234 567 890',
            'commission_percentage' => '10.00',
            'maintenance_mode' => '0',
        ];

        foreach ($siteSettings as $key => $value) {
            \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
