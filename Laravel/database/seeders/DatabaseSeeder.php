<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use App\Models\Address;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //Read and execute the SQL file
        $path = database_path('sql_insert.sql');
        $sql = File::get($path);

        DB::unprepared($sql);

        // Create a test user(admin);
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@promart.com',
            'role' => 'admin',
            'email_verified_at' => now(),
            'password' => 'admin123',
            'profile' => 'storage/profiles/admin.jpg',
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);

        // Create a test user(seller);
        User::create([
            'name' => 'ProMart Enterprises',
            'email' => 'seller@promart.com',
            'role' => 'seller',
            'email_verified_at' => now(),
            'password' => 'password123',
            'profile' => 'storage/profiles/vendor.jpg',
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);

        // Create a test user(customer);
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@promart.com',
            'role' => 'customer',
            'email_verified_at' => now(),
            'password' => 'password123',
            // 'password' => Hash::make('password123'),
            'profile' => 'storage/profiles/test_profile.jpg',
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);

        // 1. Home Address
        $address = Address::create([
            'user_id' => $user->id,
            'label'   => 'Home',
            'address' => 'Plot 14, Kira-Najjera Road',
            'city'    => 'Kampala',
            'region'  => 'Central Region',
            'country' => 'Uganda',
            'zipcode' => '00256',
        ]);

        // 2. Work Address
        Address::create([
            'user_id' => $user->id,
            'label'   => 'Work',
            'address' => 'Plot 22, Lumumba Avenue, Nakasero',
            'city'    => 'Kampala',
            'region'  => 'Central Region',
            'country' => 'Uganda',
            'zipcode' => '00256',
        ]);

        Customer::create([
            'id' => $user->id ,
            'phone' => '+256772123456',
            'date_of_birth' => '2000-08-24',
            'primary_address_id'   => $address->id,
            'bio' => null,
            'gender' => 'male',
            'age_group' => '26-35',
            'income_bracket' => 'middle',
            'purchase_frequency' => 'monthly',
            'shopping_preferences' => json_encode(['electronics', 'books']),
        ]);
    }
}
