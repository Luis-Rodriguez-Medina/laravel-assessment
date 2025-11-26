<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
	public function store(Request $request)
	{
		if (!$request->user()->isExecutive()) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$validated = $request->validate([
			'name' => ['required', 'string', 'max:255', Rule::unique('teams', 'name')],
		]);

		$team = Team::create(['name' => $validated['name']]);

		return response()->json(['team' => $team], 201);
	}

	public function addUser(Request $request, Team $team)
	{
		if (!$request->user()->isExecutive()) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$validated = $request->validate([
			'user_id' => ['required', 'integer', 'exists:users,id'],
			'role' => ['required', Rule::in(['manager', 'associate'])],
		]);

		if ($validated['role'] === 'manager') {
			$hasManager = $team->members()->wherePivot('role', 'manager')->exists();
			if ($hasManager) {
				return response()->json(['message' => 'Team already has a manager'], 422);
			}
		}

		$user = User::findOrFail($validated['user_id']);
		$team->members()->syncWithoutDetaching([$user->id => ['role' => $validated['role']]]);

		return response()->json(['message' => 'User added to team']);
	}
}


