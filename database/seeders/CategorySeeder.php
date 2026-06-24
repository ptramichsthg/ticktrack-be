<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Teknis',
                'description' => 'Masalah teknis dan troubleshooting',
                'color' => '#3B82F6',
                'active' => true,
            ],
            [
                'name' => 'Billing',
                'description' => 'Pertanyaan seputar pembayaran dan tagihan',
                'color' => '#F59E0B',
                'active' => true,
            ],
            [
                'name' => 'Akun',
                'description' => 'Masalah akun dan autentikasi',
                'color' => '#10B981',
                'active' => true,
            ],
            [
                'name' => 'Fitur',
                'description' => 'Permintaan fitur baru',
                'color' => '#8B5CF6',
                'active' => true,
            ],
            [
                'name' => 'Bug',
                'description' => 'Laporan bug dan error',
                'color' => '#EF4444',
                'active' => true,
            ],
            [
                'name' => 'Lainnya',
                'description' => 'Kategori umum lainnya',
                'color' => '#6B7280',
                'active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
