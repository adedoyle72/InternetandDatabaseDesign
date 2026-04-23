<?php

namespace Tests\Feature\Project;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProjectValidationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function create_fails_with_invalid_data()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('projects.store'), [
            'title' => '',
            'short_description' => '',
            /*'phase' => 'invalid',*/
            'start_date' => 'not-a-date',
        ]);

        $response->assertSessionHasErrors([
            'title',
            'short_description',
            /*'phase',*/
            'start_date',
        ]);
    }

    #[Test]
    public function update_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $project = \App\Models\Project::factory()->create([
            'uid' => $user->uid,
        ]);

        $response = $this->actingAs($user)->put(route('projects.update', $project->pid), [
            'title' => '',
            'short_description' => '',
            /*'phase' => 'invalid',*/
            'start_date' => 'not-a-date',
        ]);

        $response->assertSessionHasErrors([
            'title',
            'short_description',
            /*'phase',*/
            'start_date',
        ]);
    }
}
