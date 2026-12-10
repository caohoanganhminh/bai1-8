<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('tbl_admin')->updateOrInsert(
            ['admin_email' => 'admin@gmail.com'],
            [
                'admin_password' => md5('123456'),
                'admin_name' => 'Quản trị viên',
                'admin_phone' => '0900000000',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $categories = [
            ['category_name' => 'Điện thoại', 'category_desc' => 'Điện thoại di động', 'category_status' => 1],
            ['category_name' => 'Laptop', 'category_desc' => 'Máy tính xách tay', 'category_status' => 1],
            ['category_name' => 'Phụ kiện', 'category_desc' => 'Phụ kiện công nghệ', 'category_status' => 1],
        ];

        foreach ($categories as $category) {
            DB::table('tbl_category_product')->updateOrInsert(
                ['category_name' => $category['category_name']],
                $category + ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $this->call(ItemsTableSeeder::class);
    }
}
