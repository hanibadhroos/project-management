<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CommentTest extends TestCase
{
   use RefreshDatabase;

    public function test_user_can_add_comment(){
        $user = User::factory()->create(['role'=>'user']);
        $task = Task::factory()->create(['assigned_to'=>$user->id]);
        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/tasks/{$task->id}/comments', [
            'body'=> 'This is a test comment'
        ]);


        $response->assertStatus(201)
                 ->assertJson(['body'=>'This is a test comment']);
    }
}
