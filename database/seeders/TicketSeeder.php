<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();
        
        if ($users->isEmpty() || $categories->isEmpty()) {
            $this->command->warn('Please run AdminUserSeeder and CategorySeeder first!');
            return;
        }

        $statuses = ['open', 'in_progress', 'resolved', 'rejected'];
        $priorities = ['low', 'medium', 'high'];
        
        $titles = [
            'Tidak bisa login ke sistem',
            'Error saat upload file',
            'Lupa password akun',
            'Fitur export tidak berfungsi',
            'Tampilan rusak di mobile',
            'Notifikasi tidak muncul',
            'Data tidak tersimpan',
            'Aplikasi lemot',
            'Bug pada form input',
            'Request fitur baru',
        ];

        // Generate tickets for the last 3 months
        for ($month = 0; $month < 3; $month++) {
            $ticketsPerMonth = rand(15, 30);
            
            for ($i = 0; $i < $ticketsPerMonth; $i++) {
                $createdAt = Carbon::now()->subMonths($month)->subDays(rand(0, 28));
                $status = $statuses[array_rand($statuses)];
                
                $updatedAt = $createdAt->copy()->addHours(rand(1, 48));
                
                Ticket::create([
                    'code' => 'TKT-' . strtoupper(Str::random(6)),
                    'user_id' => $users->random()->id,
                    'category_id' => $categories->random()->id,
                    'title' => $titles[array_rand($titles)],
                    'description' => 'Deskripsi detail masalah yang dialami pengguna.',
                    'status' => $status,
                    'priority' => $priorities[array_rand($priorities)],
                    'assigned_to' => $status !== 'open' ? $users->where('role', 'admin')->first()->id : null,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]);
            }
        }

        $this->command->info('Tickets seeded successfully!');
    }
}
