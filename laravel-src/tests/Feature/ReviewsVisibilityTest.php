<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Review;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReviewsVisibilityTest extends TestCase
{
	use RefreshDatabase;

	protected function setUp(): void
	{
		parent::setUp();
		$this->artisan('migrate');
	}

	public function test_executive_sees_reviewer_name_on_project_reviews(): void
	{
		$exec = User::create([
			'name' => 'Exec',
			'email' => 'exec@example.com',
			'password' => Hash::make('password'),
			'global_role' => 'executive',
		]);
		$associate = User::create([
			'name' => 'Assoc',
			'email' => 'assoc@example.com',
			'password' => Hash::make('password'),
		]);
		$team = Team::create(['name' => 'A']);
		$team->members()->attach($associate->id, ['role' => 'associate']);
		$project = Project::create(['name' => 'P']);
		$project->teams()->attach($team->id);

		Review::create([
			'reviewer_id' => $associate->id,
			'subject_type' => 'project',
			'subject_id' => $project->id,
			'rating' => 4,
		]);

		$token = $exec->createToken('t', ['exec'])->plainTextToken;
		$response = $this->withHeader('Authorization', "Bearer {$token}")
			->getJson("/api/projects/{$project->id}/reviews");

		$response->assertOk();
		$response->assertJsonPath('data.0.reviewer.name', 'Assoc');
	}

	public function test_associate_does_not_see_reviewer_name_on_project_reviews(): void
	{
		$assoc1 = User::create([
			'name' => 'Assoc1',
			'email' => 'assoc1@example.com',
			'password' => Hash::make('password'),
		]);
		$assoc2 = User::create([
			'name' => 'Assoc2',
			'email' => 'assoc2@example.com',
			'password' => Hash::make('password'),
		]);
		$team = Team::create(['name' => 'B']);
		$team->members()->attach($assoc1->id, ['role' => 'associate']);
		$team->members()->attach($assoc2->id, ['role' => 'associate']);
		$project = Project::create(['name' => 'Q']);
		$project->teams()->attach($team->id);

		Review::create([
			'reviewer_id' => $assoc2->id,
			'subject_type' => 'project',
			'subject_id' => $project->id,
			'rating' => 5,
		]);

		$token = $assoc1->createToken('t')->plainTextToken;
		$response = $this->withHeader('Authorization', "Bearer {$token}")
			->getJson("/api/projects/{$project->id}/reviews");

		$response->assertOk();
		$response->assertJsonPath('data.0.reviewer', null);
	}
}


