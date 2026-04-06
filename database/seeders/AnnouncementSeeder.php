<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@schoolhub.test')->first();

        $items = [
            ['title' => 'Mid-term break notice', 'body' => 'Mid-term break starts next Friday. Students return on Monday after the break.', 'audience' => 'all'],
            ['title' => 'Results publication', 'body' => 'Terminal exam results will be available on the dashboard after verification.', 'audience' => 'parents'],
            ['title' => 'Staff meeting', 'body' => 'All teachers should report to the conference room by 2:00 PM on Friday.', 'audience' => 'teachers'],
        ];

        foreach ($items as $item) {
            Announcement::updateOrCreate(
                ['title' => $item['title']],
                $item + ['published_at' => now(), 'created_by' => $admin?->id]
            );
        }
    }
}
