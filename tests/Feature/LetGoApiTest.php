<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\Place;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetGoApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_can_fetch_categories(): void
    {
        $response = $this->getJson('/api/v1/categories');
        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'data']);
    }

    public function test_can_fetch_places(): void
    {
        $response = $this->getJson('/api/v1/places');
        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'data', 'pagination']);
    }

    public function test_can_filter_places_by_mood(): void
    {
        $response = $this->getJson('/api/v1/places?mood=chill');
        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'data']);
    }

    public function test_can_fetch_events(): void
    {
        $response = $this->getJson('/api/v1/events');
        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'data', 'pagination']);
    }

    public function test_can_fetch_social_plans(): void
    {
        $response = $this->getJson('/api/v1/plans');
        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'data', 'pagination']);
    }

    public function test_user_can_register_and_receive_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Kavya Verma',
            'email' => 'kavya' . time() . '@example.com',
            'password' => 'secret123',
            'city' => 'Mumbai',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['status', 'token', 'user']);
    }

    public function test_user_can_login(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'aarav@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'token', 'user']);
    }

    public function test_can_generate_ai_outing_plan(): void
    {
        $response = $this->postJson('/api/v1/ai/plan', [
            'city' => 'Mumbai',
            'mood' => 'chill',
            'participants' => 3,
            'budget' => 1200,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'plan_title',
                'budget_summary' => ['estimated_per_person', 'total_group_cost'],
                'itinerary',
            ]);
    }
}
