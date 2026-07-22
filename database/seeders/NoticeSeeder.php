<?php

namespace Database\Seeders;

use App\Models\Notice;
use Illuminate\Database\Seeder;

class NoticeSeeder extends Seeder
{
    public function run(): void
    {
        Notice::create([
            'title' => 'Annual General Meeting 2082',
            'description' => 'All members are requested to attend the AGM.',
            'type' => 'Announcement',
            'publish_date' => now()->subDays(5),
            'expiry_date' => now()->addDays(10),
            'is_active' => true,
            'link' => null,
            'image' => null,
        ]);

        Notice::create([
            'title' => 'New Savings Plan "Golden Future"',
            'description' => 'Special interest rates – contact us today.',
            'type' => 'Notice',
            'publish_date' => now()->subDays(10),
            'expiry_date' => now()->addDays(20),
            'is_active' => true,
            'link' => 'https://example.com/savings',
            'image' => null,
        ]);

        Notice::create([
            'title' => 'Cooperative Training Program',
            'description' => 'Free financial literacy training for members.',
            'type' => 'Event',
            'publish_date' => now()->subDays(2),
            'expiry_date' => now()->addDays(30),
            'is_active' => true,
            'link' => null,
            'image' => null,
        ]);
    }
}