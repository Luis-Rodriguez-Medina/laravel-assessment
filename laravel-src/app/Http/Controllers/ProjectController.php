<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
	public function store(Request $request)
	{
		if (!$request->user()->isExecutive()) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$validated = $request->validate([
			'name' => ['required', 'string', 'max:255', Rule::unique('projects', 'name')],
			'description' => ['nullable', 'string'],
		]);

		$project = Project::create([
			'name' => $validated['name'],
			'description' => $validated['description'] ?? null,
		]);

		return response()->json(['project' => $project], 201);
	}

	public function attachTeam(Request $request, Project $project)
	{
		if (!$request->user()->isExecutive()) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$validated = $request->validate([
			'team_id' => ['required', 'integer', 'exists:teams,id'],
		]);

		$team = Team::findOrFail($validated['team_id']);
		$project->teams()->syncWithoutDetaching([$team->id]);

		return response()->json(['message' => 'Team attached to project']);
	}
}


