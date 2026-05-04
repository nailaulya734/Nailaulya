<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Posts;
use App\Models\User;

class postSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user_id = User::select('id')->first();
        Posts::create([
            'title' => 'title',
            'content' => 'content',
            'status' => 'published',
            'user_id' => $user_id->id
        ]);
    }
}
