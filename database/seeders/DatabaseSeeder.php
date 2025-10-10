<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions safely
        $permissions = [
            'manage-users',
            'view-products',
            'create-products',
            'update-products',
            'delete-products',
            'view-donations',
            'create-donations',
            'edit-donations',
            'delete-donations',
            'view-issues',
            'create-issues',
            'edit-issues',
            'delete-issues',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles safely
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $donatorRole = Role::firstOrCreate(['name' => 'donator']);
        $issuerRole = Role::firstOrCreate(['name' => 'issuer']);

        // Assign permissions
        $adminRole->givePermissionTo(Permission::all());
        $donatorRole->syncPermissions(['view-products', 'create-donations', 'view-donations']);
        $issuerRole->syncPermissions(['view-products', 'create-issues', 'view-issues']);

        // Create users
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => bcrypt('password')]
        );
        $admin->assignRole('admin');

        $donator = User::firstOrCreate(
            ['email' => 'donator@example.com'],
            ['name' => 'Donator User', 'password' => bcrypt('password')]
        );
        $donator->assignRole('donator');

        $issuer = User::firstOrCreate(
            ['email' => 'issuer@example.com'],
            ['name' => 'Issuer User', 'password' => bcrypt('password')]
        );
        $issuer->assignRole('issuer');

        // Create sample products & inventory
        $products = [
            ['name' => 'Rice', 'description' => '10kg bag', 'unit_price' => 15.00],
            ['name' => 'Wheat Flour', 'description' => '5kg bag', 'unit_price' => 8.00],
            ['name' => 'Oil', 'description' => '1L bottle', 'unit_price' => 5.00],
        ];

        DB::transaction(function () use ($products) {
            foreach ($products as $data) {
                $product = Product::firstOrCreate(['name' => $data['name']], $data);
                Inventory::firstOrCreate(['product_id' => $product->id], ['quantity' => 100]);
            }
        });
    }
}
