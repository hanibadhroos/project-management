<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use App\Services\TaskAssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\TestCase;

class TaskAssignmentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_assign_task_to_valid_user()
    {
        $user = User::factory()->create(['role'=>'user']);
        $task = Task::factory()->create();

        $service = new TaskAssignmentService();
        $assignedTask = $service->assignTask($task, $user);

        $this->assertEquals($user->id, $assignedTask->assigned_to);
    }

    public function test_cannot_assign_task_to_admin()
    {
        $admin = User::factory()->create(['role'=>'admin']);
        $task = Task::factory()->create();

        $service = new TaskAssignmentService();

        $this->expectException(\Exception::class);
        $service->assignTask($task, $admin);
    }

}
