<?php

namespace Tests\Feature\Project;

use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function guest_cannot_access_private_project_routes()
    {
        $project = Project::factory()->create();

        $this->get(route('projects.index'))->assertRedirect(route('login'));
        $this->get(route('projects.create'))->assertRedirect(route('login'));
        $this->post(route('projects.store'), [])->assertRedirect(route('login'));
        $this->get(route('projects.edit', $project->pid))->assertRedirect(route('login'));
        $this->put(route('projects.update', $project->pid), [])->assertRedirect(route('login'));
        $this->delete(route('projects.destroy', $project->pid))->assertRedirect(route('login'));
    }

    #[Test]
    public function authenticated_user_can_create_project_with_valid_data()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('projects.store'), [
            'title' => 'My Project',
            'short_description' => 'A valid short description',
            'phase' => 'design',
            'start_date' => '2024-01-01',
            'end_date' => '2024-02-01',
        ]);

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'title' => 'My Project',
            'uid'   => $user->uid,
        ]);
    }

    #[Test]
    public function owner_can_update_their_project()
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['uid' => $user->uid]);

        $response = $this->actingAs($user)->put(route('projects.update', $project->pid), [
            'title' => 'Updated Title',
            'short_description' => 'Updated description',
            'phase' => 'development',
            'start_date' => '2024-01-10',
            'end_date' => '2024-02-10',
        ]);

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'pid' => $project->pid,
            'title' => 'Updated Title',
        ]);
    }

    #[Test]
    public function owner_can_delete_their_project()
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['uid' => $user->uid]);

        $response = $this->actingAs($user)->delete(route('projects.destroy', $project->pid));

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseMissing('projects', [
            'pid' => $project->pid,
        ]);
    }
}
