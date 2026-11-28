<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PlanWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_authenticated_user_can_create_outing_plan(): void
    {
        $user = User::where('email', 'aarav@example.com')->first();
        Sanctum::actingAs($user);

        $category = Category::first();

        $response = $this->postJson('/api/v1/plans', [
            'title' => 'Sunday Street Art & Specialty Brews',
            'description' => 'Exploring the creative murals in Bandra with fellow photographers.',
            'category_id' => $category->id,
            'date' => date('Y-m-d', strtotime('+2 days')),
            'start_time' => '10:00 AM',
            'end_time' => '01:00 PM',
            'venue_name' => 'Subko Bandra',
            'address' => 'Chapel Road, Ranwar, Bandra West',
            'city' => 'Mumbai',
            'area' => 'Bandra',
            'estimated_budget' => 350,
            'min_participants' => 2,
            'max_participants' => 8,
            'is_public' => true,
            'requires_approval' => true,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.title', 'Sunday Street Art & Specialty Brews');
    }

    public function test_user_can_request_to_join_and_host_can_approve(): void
    {
        $host = User::where('email', 'aarav@example.com')->first();
        $applicant = User::where('email', 'riya@example.com')->first();
        $plan = Plan::where('host_id', $host->id)->first();

        // Applicant requests to join
        Sanctum::actingAs($applicant);
        $joinResponse = $this->postJson("/api/v1/plans/{$plan->id}/join", [
            'note' => 'I would love to join for the sunset and chai!',
        ]);

        $joinResponse->assertStatus(200);

        // Host reviews and approves
        Sanctum::actingAs($host);
        $participant = $plan->participants()->where('user_id', $applicant->id)->first();

        $approvalResponse = $this->postJson("/api/v1/plans/{$plan->id}/requests/{$participant->id}", [
            'action' => 'approve',
        ]);

        $approvalResponse->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('participant.status', 'approved');
    }
}
