<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProjectTest extends TestCase
{

    use RefreshDatabase;

    public function tset_admin_can_create_project(){
        $admin = User::factory()->create(['role'=> 'admin']);
        ////To make this user do all requests
        $this->actingAs($admin, 'sanctum');

        $response = $this->postJson('/api/projects', [
            'title'=>'Test Project',
            'description'=>'Description',
            'start_date'=>'2026-01-01',
            'end_date'=>'2026-12-31'
        ]);

        $response->assertStatus(201)
                 ->assertJson(['title'=>'Test Project']);

    }
}
