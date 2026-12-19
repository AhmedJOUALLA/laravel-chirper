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

    public function test_author_can_update_own_comment(): void
    {
        //arrange
        $user = User::factory()->create();
        $comment = Comment::factory()->create([
            "user_id" => $user->id,
            "content" => "Old content",
        ]);

        // act
        $response = $this->actingAs($user)->put(
            route("comments.update", $comment),
            ["content" => "New content"],
        );

        // assert
        $response->assertRedirect(url("/") . "#chirp-" . $comment->chirp_id);
        $response->assertSessionHas("success");
        $this->assertDatabaseHas("comments", [
            "id" => $comment->id,
            "content" => "New content",
        ]);
        $this->assertDatabaseMissing("comments", [
            "content" => "Old content",
        ]);
    }

    public function test_other_user_cannot_edit_comment(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $comment = Comment::factory()->create([
            "user_id" => $author->id,
        ]);

        //act
        $response = $this->actingAs($other)->get(
            route("comments.edit", $comment),
        );

        //assert
        $response->assertForbidden();
    }

    public function test_other_user_cannot_update_comment(): void
    {
        //arrange
        $author = User::factory()->create();
        $other = User::factory()->create();
        $comment = Comment::factory()->create([
            "user_id" => $author->id,
            "content" => "Original content",
        ]);

        // act
        $response = $this->actingAs($other)->put(
            route("comments.update", $comment),
            ["content" => "Hacked content"],
        );

        //assert
        $response->assertForbidden();
        $this->assertDatabaseHas("comments", [
            "id" => $comment->id,
            "content" => "Original content",
        ]);
        $this->assertDatabaseMissing("comments", [
            "content" => "Hacked content",
        ]);
    }

    public function test_author_can_delete_comment(): void
    {
        //arrange
        $user = User::factory()->create();
        $comment = Comment::factory()->create([
            "user_id" => $user->id,
        ]);

        //act
        $response = $this->actingAs($user)->delete(
            route("comments.destroy", $comment),
        );

        //assert
        $response->assertRedirect();
        $this->assertDatabaseMissing("comments", [
            "id" => $comment->id,
        ]);
    }
    public function test_other_user_cannot_delete_comment(): void
    {
        //act
        $author = User::factory()->create();
        $other = User::factory()->create();
        $comment = Comment::factory()->create([
            "user_id" => $author->id,
        ]);

        //act
        $response = $this->actingAs($other)->delete(
            route("comments.destroy", $comment),
        );

        //assert
        $response->assertForbidden();
        $this->assertDatabaseHas("comments", [
            "id" => $comment->id,
        ]);
    }

    public function test_user_can_like_and_unlike_comment(): void
    {
        //arrange
        $user = User::factory()->create();
        $comment = Comment::factory()->create();

        //act1: premier clic= like
        $this->actingAs($user)->post(route("comments.like", $comment));

        //assert 1
        $this->assertDatabaseHas("comment_user", [
            "user_id" => $user->id,
            "comment_id" => $comment->id,
        ]);

        //act 2: deuxieme clic = unlike
        $this->actingAs($user)->post(route("comments.like", $comment));

        //assert 2
        $this->assertDatabaseHas("comment_user", [
            "user_id" => $user->id,
            "comment_id" => $comment->id,
        ]);
    }

    public function test_guest_cannot_like_comment(): void
    {
        $comment = Comment::factory()->create();

        $response = $this->post(route("comments.like", $comment));

        $response->assertRedirect(route("login"));
        $this->assertDatabaseCount("comment_user", 0);
    }
}
