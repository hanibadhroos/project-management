<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
{

    use RefreshDatabase;

    public function test_manager_can_update_task()
    {
        $manager = User::factory()->create(['role'=>'manager']);
        $project = Project::factory()->create(['created_by'=>$manager->id]);
        $task = Task::factory()->create(['project_id'=>$project->id, 'assigned_to'=>$manager->id]);

        $this->actingAs($manager,'sanctum');

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status'=>'done'
        ]);

        $response->assertStatus(200)
                 ->assertJson(['status'=>'done']);
    }

}
