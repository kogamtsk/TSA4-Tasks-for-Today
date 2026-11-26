<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin01',
            'full_name' => 'Andrea Faith Tomilloso',
            'email' => 'andrea@example.com',
            'password' => 'password',
        ]);

        foreach ([
            ['Finish Laravel TSA4 setup', 'pending', 0],
            ['Review authentication routes', 'pending', 0],
            ['Test task validation', 'done', 0],
            ['Prepare project documentation', 'pending', 1],
            ['Check database migrations', 'done', -1],
            ['Create task notification email', 'pending', -1],
            ['Test archived task filtering', 'pending', 2],
            ['Capture final screenshots', 'pending', 3],
        ] as [$title, $status, $offset]) {
            Task::create([
                'title' => $title,
                'status' => $status,
                'task_date' => now()->addDays($offset)->toDateString(),
                'is_archived' => false,
            ]);
        }
    }
}
