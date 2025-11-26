<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class AdvisorController extends Controller
{
	public function store(Request $request, Project $project)
	{
		if (!$request->user()->isExecutive()) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$validated = $request->validate([
			'user_id' => ['required', 'integer', 'exists:users,id'],
		]);

		$user = User::findOrFail($validated['user_id']);
		// In this simple version, any non-executive can be an advisor.
		if ($user->isExecutive()) {
			return response()->json(['message' => 'Executives cannot be advisors'], 422);
		}

		$project->advisors()->syncWithoutDetaching([$user->id]);

		return response()->json(['message' => 'Advisor assigned']);
	}
}


