<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Review;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
	public function run(): void
	{
		$exec = User::updateOrCreate(
			['email' => 'exec@example.com'],
			[
				'name' => 'Executive',
				'password' => Hash::make('password'),
				'global_role' => 'executive',
			]
		);

		$managerA = User::updateOrCreate(
			['email' => 'manager.a@example.com'],
			[
				'name' => 'Manager A',
				'password' => Hash::make('password'),
				'global_role' => null,
			]
		);
		$assocA1 = User::updateOrCreate(
			['email' => 'associate.a1@example.com'],
			[
				'name' => 'Associate A1',
				'password' => Hash::make('password'),
				'global_role' => null,
			]
		);
		$assocA2 = User::updateOrCreate(
			['email' => 'associate.a2@example.com'],
			[
				'name' => 'Associate A2',
				'password' => Hash::make('password'),
				'global_role' => null,
			]
		);

		$managerB = User::updateOrCreate(
			['email' => 'manager.b@example.com'],
			[
				'name' => 'Manager B',
				'password' => Hash::make('password'),
				'global_role' => null,
			]
		);
		$assocB1 = User::updateOrCreate(
			['email' => 'associate.b1@example.com'],
			[
				'name' => 'Associate B1',
				'password' => Hash::make('password'),
				'global_role' => null,
			]
		);

		$teamAlpha = Team::firstOrCreate(['name' => 'Alpha']);
		$teamBravo = Team::firstOrCreate(['name' => 'Bravo']);

		$teamAlpha->members()->syncWithoutDetaching([
			$managerA->id => ['role' => 'manager'],
			$assocA1->id => ['role' => 'associate'],
			$assocA2->id => ['role' => 'associate'],
		]);
		$teamBravo->members()->syncWithoutDetaching([
			$managerB->id => ['role' => 'manager'],
			$assocB1->id => ['role' => 'associate'],
		]);

		$projectX = Project::firstOrCreate(['name' => 'Project X'], ['description' => 'Top secret X']);
		$projectY = Project::firstOrCreate(['name' => 'Project Y'], ['description' => 'Collaboration Y']);

		$projectX->teams()->syncWithoutDetaching([$teamAlpha->id]);
		$projectY->teams()->syncWithoutDetaching([$teamAlpha->id, $teamBravo->id]);

		// Advisor: Manager B advises on Project X
		$projectX->advisors()->syncWithoutDetaching([$managerB->id]);

		// Sample reviews
		Review::create([
			'reviewer_id' => $assocA1->id,
			'subject_type' => 'project',
			'subject_id' => $projectX->id,
			'rating' => 4,
			'comment' => 'Great progress.',
		]);
		Review::create([
			'reviewer_id' => $managerA->id,
			'subject_type' => 'user',
			'subject_id' => $assocA2->id,
			'rating' => 5,
			'comment' => 'Outstanding performance.',
		]);
		Review::create([
			'reviewer_id' => $managerB->id,
			'subject_type' => 'project',
			'subject_id' => $projectX->id,
			'rating' => 3,
			'comment' => 'Advisor feedback: needs risk mitigation.',
		]);
	}
}


