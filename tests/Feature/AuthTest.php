<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{

    use RefreshDatabase;

    public function test_user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name'=>'Test User',
            'email'=>'test@example.com',
            'password'=>'password',
            'role'=>'user'
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['user'=>['id','name','email','role']]);
    }

    public function test_user_can_login(){
        $user = User::factory()->create(['password'=> bcrypt('password')]);

        $response = $this->postJson('/api/login',[
            'email'=> $user->email,
            'password'=> 'password'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'access_token', 'token_type'
            ]);
    }
}
