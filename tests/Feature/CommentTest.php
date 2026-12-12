<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Comment;
use App\Models\Chirp;
use App\Models\User;

class CommentTest extends TestCase
{
    use RefreshDatabase;
    public function test_guest_cannot_comment(): void
    {
        // arrange
        $chirp = Chirp::factory()->create();

        // act
        $response = $this->post(route("chirps.comment", $chirp), [
            "content" => "Hello",
        ]);

        // assert
        $response->assertRedirect(route("login"));
        $this->assertDatabaseCount("comments", 0);
    }
    public function test_authenticated_user_can_comment(): void
    {
        // arrange
        $user = User::factory()->create();
        $chirp = Chirp::factory()->create();

        // act
        $response = $this->actingAs($user)->post(
            route("chirps.comment", $chirp),
            [
                "content" => "Hello",
            ],
        );

        $response->assertRedirect();
        $this->assertDatabaseCount("comments", 1);
        $this->assertDatabaseHas("comments", [
            "content" => "Hello",
            "user_id" => $user->id,
            "chirp_id" => $chirp->id,
        ]);
    }

    public function test_comment_content_is_required(): void
    {
        // arrange
        $user = User::factory()->create();
        $chirp = Chirp::factory()->create();
    
        // act
        $response = $this->actingAs($user)->post(
            route("chirps.comment", $chirp),
            ["content" => ""],
        );
    
        // assert
        $response->assertSessionHasErrors(
            "content",
            errorBag: "comment" . $chirp->id,
        );
        $this->assertDatabaseCount("comments", 0);
    }

}
