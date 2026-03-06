<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PostStatus;

class PostStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'published', 'description' => 'Post is visible to everyone'],
            ['name' => 'draft', 'description' => 'Post is saved but not published'],
            ['name' => 'scheduled', 'description' => 'Post is scheduled for future publishing'],
            ['name' => 'review', 'description' => 'Post is awaiting review'],
            ['name' => 'archived', 'description' => 'Post is archived and not visible publicly'],
            ['name' => 'deleted', 'description' => 'Post is marked as deleted'],
        ];

        foreach ($statuses as $status) {
            PostStatus::create($status);
        }
    }
}