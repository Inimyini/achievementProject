<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    /** @test */
public function changePasswordTest()
{
    $user = User::factory()->create();
    $id = $user->id;
    
    $request = [
        'password' => 'bad_pass',
        'new_password' => 'b3tter.Pa5worD',
        'new_password_confirmation' => 'b3tter.Pa5worD'
    ];
    
    $response = $this->json('PUT', '/user/change-password/'.$id, $request);
    
    $response->assertJson(['message' => 'Password changed successfully.']);
}

}
