<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Comment;
use App\Models\Chirp;
use App\Models\User;


class CommentTest extends TestCase
{
    use RefreshDatabase;
    public function test_guest_cannot_comment():void 
    {
        // arrange
        $chirp = Chirp::factory()->create();
        
        // act 
        $response = $this->post(route('chirps.comment', $chirp), [
            'content' => 'Hello',
        ]);

        // assert 
        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('comments', 0);
    }
}
