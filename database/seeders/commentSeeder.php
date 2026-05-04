<?php

namespace Database\Seeders;

use App\Models\Comments;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Posts;

class commentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user_id = User::select('id')->first();
        $post_id = Posts::select('id')->first();
        Comments::create([
            'comment' => 'comment',
            'post_id' => $post_id->id,
            'user_id' => $user_id->id
        ]);
    }
}
