<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
// use Illuminate\Foundation\Testing\RefreshDatabase;

class PostTest extends TestCase
{
    // use RefreshDatabase;

    public function test_post(): void
    {

        $response = $this->postJson('/api/v1/auth/posts', [
            'user_id' => "1",
            'title' => 'cobann',
            'content' => 'bosaaaa',
            'status' => 'published',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);
    }
}