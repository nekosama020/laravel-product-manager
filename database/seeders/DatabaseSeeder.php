<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Tạo 10 Danh Mục
        $categories = [
            'Điện thoại thông minh',
            'Laptop & Macbook',
            'Máy tính bảng (Tablet)',
            'Đồng hồ thông minh',
            'Phụ kiện công nghệ',
            'Thiết bị âm thanh',
            'Tivi & Màn hình',
            'Máy ảnh & Quay phim',
            'Thiết bị gia dụng',
            'Thời trang & Thể thao'
        ];

        foreach ($categories as $catName) {
            Category::create(['name' => $catName]);
        }

        // 2. Tạo 10 Sản Phẩm tương ứng với các danh mục trên
        $products = [
            ['name' => 'iPhone 15 Pro Max 256GB', 'price' => 29990000, 'category_id' => 1],
            ['name' => 'MacBook Air M2 8GB/256GB', 'price' => 24500000, 'category_id' => 2],
            ['name' => 'iPad Pro 11 inch 2024', 'price' => 21000000, 'category_id' => 3],
            ['name' => 'Apple Watch Series 9', 'price' => 10500000, 'category_id' => 4],
            ['name' => 'Cáp sạc nhanh Anker 20W', 'price' => 350000, 'category_id' => 5],
            ['name' => 'Tai nghe AirPods Pro 2', 'price' => 5800000, 'category_id' => 6],
            ['name' => 'Smart Tivi Samsung 4K 65 inch', 'price' => 14900000, 'category_id' => 7],
            ['name' => 'Máy ảnh Sony Alpha A6400', 'price' => 22000000, 'category_id' => 8],
            ['name' => 'Nồi chiên không dầu Philips', 'price' => 2500000, 'category_id' => 9],
            ['name' => 'Balo thể thao Nike', 'price' => 1200000, 'category_id' => 10],
        ];

        foreach ($products as $prod) {
            Product::create([
                'name' => $prod['name'],
                'price' => $prod['price'],
                'quantity' => rand(10, 100), // Random số lượng từ 10 đến 100
                'category_id' => $prod['category_id'],
                'image' => null // Bỏ trống ảnh ban đầu
            ]);
        }
    }
}
