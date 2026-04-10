<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder
 * Seeds sample data: Admin, Customer, Categories, Products, Orders.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Create Admin ──
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@hotwheels.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'mobile'   => '9876543210',
            'address'  => 'Hot Wheels Store, CG Road, Ahmedabad, Gujarat - 380009',
        ]);

        // ── Create Sample Customers ──
        $customer1 = User::create([
            'name'     => 'Rahul Sharma',
            'email'    => 'customer@hotwheels.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
            'mobile'   => '9988776655',
            'address'  => '23, Satellite Road, Ahmedabad, Gujarat - 380015',
        ]);

        $customer2 = User::create([
            'name'     => 'Priya Patel',
            'email'    => 'priya@example.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
            'mobile'   => '9123456780',
            'address'  => '45, Vastrapur, Ahmedabad, Gujarat - 380054',
        ]);

        // ── Create Categories ──
        $toyCarsCat = Category::create([
            'category_name' => 'Toy Cars',
            'description'   => 'Die-cast toy cars for kids and collectors of all ages.',
            'status'        => 'active',
        ]);

        $trackSetsCat = Category::create([
            'category_name' => 'Track Sets',
            'description'   => 'Exciting track sets with loops, jumps, and launchers.',
            'status'        => 'active',
        ]);

        $premiumCat = Category::create([
            'category_name' => 'Premium Collections',
            'description'   => 'Rare and limited-edition Hot Wheels for serious collectors.',
            'status'        => 'active',
        ]);

        $comboCat = Category::create([
            'category_name' => 'Combo Packs',
            'description'   => 'Value-for-money combo packs with multiple vehicles.',
            'status'        => 'active',
        ]);

        $accessoriesCat = Category::create([
            'category_name' => 'Accessories',
            'description'   => 'Storage cases, display stands, and other accessories.',
            'status'        => 'active',
        ]);

        // ── Create Products ──
        $products = [
            // Toy Cars
            ['category_id' => $toyCarsCat->id, 'product_name' => 'Hot Wheels Ferrari F40', 'brand' => 'Hot Wheels', 'model_code' => 'HW-001', 'description' => 'Classic Ferrari F40 die-cast metal car, 1:64 scale.', 'price' => 149.00, 'stock' => 50, 'is_featured' => true, 'status' => 'active'],
            ['category_id' => $toyCarsCat->id, 'product_name' => 'Hot Wheels Lamborghini Huracán', 'brand' => 'Hot Wheels', 'model_code' => 'HW-002', 'description' => 'Exotic Lamborghini Huracán, bright orange finish.', 'price' => 179.00, 'stock' => 35, 'is_featured' => true, 'status' => 'active'],
            ['category_id' => $toyCarsCat->id, 'product_name' => 'Hot Wheels Porsche 911 GT3', 'brand' => 'Hot Wheels', 'model_code' => 'HW-003', 'description' => 'Iconic Porsche 911 GT3 in racing trim.', 'price' => 159.00, 'stock' => 28, 'is_featured' => false, 'status' => 'active'],
            ['category_id' => $toyCarsCat->id, 'product_name' => 'Hot Wheels Bugatti Chiron', 'brand' => 'Hot Wheels', 'model_code' => 'HW-004', 'description' => 'Ultra-luxury Bugatti Chiron, black & silver.', 'price' => 199.00, 'stock' => 20, 'is_featured' => true, 'status' => 'active'],
            ['category_id' => $toyCarsCat->id, 'product_name' => 'Hot Wheels McLaren P1', 'brand' => 'Hot Wheels', 'model_code' => 'HW-005', 'description' => 'McLaren P1 hypercar in vibrant yellow.', 'price' => 169.00, 'stock' => 40, 'is_featured' => false, 'status' => 'active'],

            // Track Sets
            ['category_id' => $trackSetsCat->id, 'product_name' => 'HW Ultimate Garage Deluxe Set', 'brand' => 'Hot Wheels', 'model_code' => 'TS-001', 'description' => '5-level parking garage with elevator, ramp, and 2 cars.', 'price' => 1499.00, 'stock' => 12, 'is_featured' => true, 'status' => 'active'],
            ['category_id' => $trackSetsCat->id, 'product_name' => 'HW Loop & Launch Track Set', 'brand' => 'Hot Wheels', 'model_code' => 'TS-002', 'description' => 'Includes 3 loops, race launcher, and 2 die-cast cars.', 'price' => 799.00, 'stock' => 18, 'is_featured' => false, 'status' => 'active'],
            ['category_id' => $trackSetsCat->id, 'product_name' => 'HW Turbo Boost Drag Strip', 'brand' => 'Hot Wheels', 'model_code' => 'TS-003', 'description' => '200cm drag strip with electric turbo launcher.', 'price' => 1299.00, 'stock' => 8, 'is_featured' => true, 'status' => 'active'],
            ['category_id' => $trackSetsCat->id, 'product_name' => 'HW City Action Set', 'brand' => 'Hot Wheels', 'model_code' => 'TS-004', 'description' => 'City-themed track with police chase elements.', 'price' => 999.00, 'stock' => 15, 'is_featured' => false, 'status' => 'active'],

            // Premium Collections
            ['category_id' => $premiumCat->id, 'product_name' => 'HW RLC Ferrari 250 GTO Red Line', 'brand' => 'Hot Wheels', 'model_code' => 'RC-001', 'description' => 'Limited edition Red Line Club Ferrari 250 GTO, real riders.', 'price' => 2499.00, 'stock' => 5, 'is_featured' => true, 'status' => 'active'],
            ['category_id' => $premiumCat->id, 'product_name' => 'HW Elite One Lamborghini Sian', 'brand' => 'Hot Wheels', 'model_code' => 'RC-002', 'description' => 'Elite One series, 1:18 scale with display case.', 'price' => 4999.00, 'stock' => 3, 'is_featured' => true, 'status' => 'active'],
            ['category_id' => $premiumCat->id, 'product_name' => 'HW Legends Tour Deora III', 'brand' => 'Hot Wheels', 'model_code' => 'RC-003', 'description' => 'Legends Tour winner replica, collector grade.', 'price' => 1999.00, 'stock' => 10, 'is_featured' => false, 'status' => 'active'],
            ['category_id' => $premiumCat->id, 'product_name' => 'HW Treasure Hunt Bone Shaker', 'brand' => 'Hot Wheels', 'model_code' => 'RC-004', 'description' => 'Super Treasure Hunt Bone Shaker, spectraflame paint.', 'price' => 3500.00, 'stock' => 4, 'is_featured' => true, 'status' => 'active'],

            // Combo Packs
            ['category_id' => $comboCat->id, 'product_name' => 'HW 5-Car Gift Set Pack', 'brand' => 'Hot Wheels', 'model_code' => 'CP-001', 'description' => 'Pack of 5 assorted die-cast cars, gift-ready packaging.', 'price' => 599.00, 'stock' => 30, 'is_featured' => false, 'status' => 'active'],
            ['category_id' => $comboCat->id, 'product_name' => 'HW 10-Car Collector Case', 'brand' => 'Hot Wheels', 'model_code' => 'CP-002', 'description' => '10 cars with storage case, assorted models.', 'price' => 999.00, 'stock' => 22, 'is_featured' => false, 'status' => 'active'],
            ['category_id' => $comboCat->id, 'product_name' => 'HW Race Team Mega Pack', 'brand' => 'Hot Wheels', 'model_code' => 'CP-003', 'description' => 'Race team themed: 6 race cars + 1 launcher.', 'price' => 799.00, 'stock' => 16, 'is_featured' => true, 'status' => 'active'],

            // Accessories
            ['category_id' => $accessoriesCat->id, 'product_name' => 'HW 100-Car Storage Case', 'brand' => 'Hot Wheels', 'model_code' => 'AC-001', 'description' => 'Carry and store up to 100 Hot Wheels cars.', 'price' => 499.00, 'stock' => 25, 'is_featured' => false, 'status' => 'active'],
            ['category_id' => $accessoriesCat->id, 'product_name' => 'HW 72-Car Display Rack', 'brand' => 'Hot Wheels', 'model_code' => 'AC-002', 'description' => 'Wall-mounted display rack for 72 cars.', 'price' => 699.00, 'stock' => 14, 'is_featured' => false, 'status' => 'active'],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        // ── Create Sample Order ──
        $product1 = Product::find(1);
        $product2 = Product::find(6);

        $order = Order::create([
            'user_id'          => $customer1->id,
            'total_amount'     => $product1->price + $product2->price,
            'order_status'     => 'delivered',
            'payment_method'   => 'COD',
            'shipping_address' => '23, Satellite Road, Ahmedabad, Gujarat - 380015',
            'remarks'          => 'Please pack carefully.',
        ]);

        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $product1->id,
            'quantity'   => 1,
            'price'      => $product1->price,
            'subtotal'   => $product1->price,
        ]);

        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $product2->id,
            'quantity'   => 1,
            'price'      => $product2->price,
            'subtotal'   => $product2->price,
        ]);

        Payment::create([
            'order_id'       => $order->id,
            'amount'         => $order->total_amount,
            'payment_status' => 'pending',
            'transaction_id' => null,
        ]);

        $this->command->info('✅ Hot Wheels Store seeding completed!');
        $this->command->info('  Admin:    admin@hotwheels.com / password');
        $this->command->info('  Customer: customer@hotwheels.com / password');
    }
}
