<?php

namespace Tests\Feature;


use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class UserTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    /*
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
*/
    /** @test */
public function updateAchievementTest()
{
    $user = User::factory()->create();
    $id = $user->id;
    
    $request = [
        'achievement_name' => 'Years in service',
        'achievement_description' => 'Congratulations!',
        'image_url' => 'https://www.google.com/url?sa=t&source=web&rct=j&url=https%3A%2F%2Fwww.etsy.com%2Fuk%2Flisting%2F202775127%2Fearth-north-america-planet-earth&ved=0CBYQjRxqFwoTCICG_PG1jpUDFQAAAAAdAAAAABAG&opi=89978449'
    ];
    
    $response = $this->json('PUT', '/api/achievement/1', $request);
    //dd($request);
    
    $response->assertJson($request);
}

}