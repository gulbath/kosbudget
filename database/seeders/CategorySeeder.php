<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Gaji', 'type' => 'income', 'icon' => 'fa-money-bill-wave', 'color' => '#22C55E'],
            ['name' => 'Uang Orang Tua', 'type' => 'income', 'icon' => 'fa-hand-holding-dollar', 'color' => '#3B82F6'],
            ['name' => 'Beasiswa', 'type' => 'income', 'icon' => 'fa-graduation-cap', 'color' => '#8B5CF6'],
            ['name' => 'Freelance', 'type' => 'income', 'icon' => 'fa-laptop-code', 'color' => '#14B8A6'],
            ['name' => 'Bonus', 'type' => 'income', 'icon' => 'fa-gift', 'color' => '#F59E0B'],
            ['name' => 'Investasi', 'type' => 'income', 'icon' => 'fa-chart-line', 'color' => '#06B6D4'],
            ['name' => 'Penjualan', 'type' => 'income', 'icon' => 'fa-store', 'color' => '#F97316'],
            ['name' => 'Lainnya', 'type' => 'income', 'icon' => 'fa-ellipsis-h', 'color' => '#64748B'],
            ['name' => 'Makan', 'type' => 'expense', 'icon' => 'fa-utensils', 'color' => '#EF4444'],
            ['name' => 'Minuman', 'type' => 'expense', 'icon' => 'fa-mug-hot', 'color' => '#F97316'],
            ['name' => 'Kos', 'type' => 'expense', 'icon' => 'fa-house-chimney', 'color' => '#8B5CF6'],
            ['name' => 'Transportasi', 'type' => 'expense', 'icon' => 'fa-car', 'color' => '#3B82F6'],
            ['name' => 'Laundry', 'type' => 'expense', 'icon' => 'fa-shirt', 'color' => '#06B6D4'],
            ['name' => 'Internet', 'type' => 'expense', 'icon' => 'fa-wifi', 'color' => '#14B8A6'],
            ['name' => 'Pulsa', 'type' => 'expense', 'icon' => 'fa-mobile-screen', 'color' => '#10B981'],
            ['name' => 'Belanja', 'type' => 'expense', 'icon' => 'fa-bag-shopping', 'color' => '#EC4899'],
            ['name' => 'Pendidikan', 'type' => 'expense', 'icon' => 'fa-book', 'color' => '#F59E0B'],
            ['name' => 'Kesehatan', 'type' => 'expense', 'icon' => 'fa-briefcase-medical', 'color' => '#EF4444'],
            ['name' => 'Hiburan', 'type' => 'expense', 'icon' => 'fa-gamepad', 'color' => '#8B5CF6'],
            ['name' => 'Tagihan', 'type' => 'expense', 'icon' => 'fa-file-invoice-dollar', 'color' => '#F43F5E'],
            ['name' => 'Investasi', 'type' => 'expense', 'icon' => 'fa-chart-pie', 'color' => '#10B981'],
            ['name' => 'Lainnya', 'type' => 'expense', 'icon' => 'fa-ellipsis-h', 'color' => '#64748B'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'user_id' => null,
                'name' => $cat['name'],
                'type' => $cat['type'],
                'icon' => $cat['icon'],
                'color' => $cat['color'],
                'is_default' => true,
                'is_active' => true,
            ]);
        }
    }
}
