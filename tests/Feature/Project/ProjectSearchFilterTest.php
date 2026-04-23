<?php

namespace Tests\Feature\Project;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProjectSearchFilterTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function public_index_can_filter_by_title()
    {
        Project::factory()->create(['title' => 'Alpha Project']);
        Project::factory()->create(['title' => 'Beta Project']);

        $response = $this->get(route('projects-public', ['title' => 'Alpha']));

        $projects = $response->viewData('projects-public');

        $this->assertTrue($projects->contains('title', 'Alpha Project'));
        $this->assertFalse($projects->contains('title', 'Beta Project'));
    }

    #[Test]
    public function public_index_can_filter_by_start_date()
    {
        Project::factory()->create(['title' => 'Old', 'start_date' => '2024-01-01']);
        Project::factory()->create(['title' => 'New', 'start_date' => '2024-02-01']);

        $response = $this->get(route('projects-public', ['start_date' => '2024-02-01']));

        $projects = $response->viewData('projects-public');

        $this->assertTrue($projects->contains('title', 'New'));
        $this->assertFalse($projects->contains('title', 'Old'));
    }

    #[Test]
    public function public_index_can_filter_by_phase()
    {
        Project::factory()->create(['title' => 'Design P', 'phase' => 'design']);
        Project::factory()->create(['title' => 'Testing P', 'phase' => 'testing']);

        $response = $this->get(route('projects-public', ['phase' => 'testing']));

        $projects = $response->viewData('projects-public');

        $this->assertTrue($projects->contains('title', 'Testing P'));
        $this->assertFalse($projects->contains('title', 'Design P'));
    }
}
