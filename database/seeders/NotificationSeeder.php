<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::first();

        if (!$user) return;

        $notifications = [
            [
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'type' => 'App\Notifications\LowStockNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $user->id,
                'data' => json_encode([
                    'title' => 'Bahan Mau Habis',
                    'message' => 'Stok Beras dan Minyak Goreng hampir habis. Segera belanja!',
                    'icon' => 'alert-triangle',
                    'color' => 'text-orange-500',
                    'bg' => 'bg-orange-50',
                ]),
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'type' => 'App\Notifications\ShoppingListReminder',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $user->id,
                'data' => json_encode([
                    'title' => 'Daftar Belanja',
                    'message' => 'Jangan lupa belanja untuk persiapan besok pagi.',
                    'icon' => 'shopping-cart',
                    'color' => 'text-blue-500',
                    'bg' => 'bg-blue-50',
                ]),
                'read_at' => null,
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHours(2),
            ],
            [
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'type' => 'App\Notifications\NewFeatureNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $user->id,
                'data' => json_encode([
                    'title' => 'Fitur Baru!',
                    'message' => 'Dashboard keuangan sekarang sudah aktif dan otomatis menghitung laba bersih.',
                    'icon' => 'sparkles',
                    'color' => 'text-purple-500',
                    'bg' => 'bg-purple-50',
                ]),
                'read_at' => null,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
        ];

        \Illuminate\Support\Facades\DB::table('notifications')->insert($notifications);
    }
}
