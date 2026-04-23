<?php

namespace Tests\Feature\Project;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PublicProjectTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function public_can_view_public_project_index()
    {
        // Arrange: create some projects
        Project::factory()->count(3)->create();

        // Act
        $response = $this->get(route('projects.public.index'));

        // Assert
        $response->assertStatus(200);
        $response->assertViewIs('projects.public.index');
        $response->assertViewHas('projects');
    }

    #[Test]
    public function public_can_view_single_public_project()
    {
        // Arrange
        $project = Project::factory()->create();

        // Act
        $response = $this->get(route('projects.public.show', $project->pid));

        // Assert
        $response->assertStatus(200);
        $response->assertViewIs('projects.public.show');
        $response->assertViewHas('project');
        $response->assertSee($project->title);
    }
}
