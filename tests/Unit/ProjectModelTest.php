<?php

namespace Tests\Unit;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProjectModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function primary_key_is_pid()
    {
        $project = new Project;

        $this->assertEquals('pid', $project->getKeyName());
        $this->assertTrue($project->incrementing);
        $this->assertEquals('int', $project->getKeyType());
    }

    #[Test]
    public function timestamps_are_disabled()
    {
        $project = new Project;

        $this->assertFalse($project->timestamps);
    }

    #[Test]
    public function project_belongs_to_user_via_uid()
    {
        $user = User::factory()->create();

        $project = Project::factory()->create([
            'uid' => $user->uid,
        ]);

        $this->assertInstanceOf(User::class, $project->user);
        $this->assertEquals($user->uid, $project->user->uid);
    }

    #[Test]
    public function fillable_fields_are_assignable()
    {
        $project = new Project([
            'uid' => 1,
            'title' => 'Test Project',
            'short_description' => 'Short description',
            'phase' => 'design',
            'start_date' => '2024-01-01',
            'end_date' => '2024-02-01',
        ]);

        $this->assertEquals(1, $project->uid);
        $this->assertEquals('Test Project', $project->title);
        $this->assertEquals('Short description', $project->short_description);
        $this->assertEquals('design', $project->phase);

        // Casted dates must be compared using format()
        $this->assertEquals('2024-01-01', $project->start_date->format('Y-m-d'));
        $this->assertEquals('2024-02-01', $project->end_date->format('Y-m-d'));
    }
}


