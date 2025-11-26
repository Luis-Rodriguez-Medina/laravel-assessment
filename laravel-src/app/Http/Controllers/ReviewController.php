<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Project;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
	public function projectIndex(Request $request, Project $project)
	{
		$user = $request->user();
		if (!$this->canViewProjectReviews($user, $project)) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$reviews = Review::where('subject_type', 'project')
			->where('subject_id', $project->id)
			->latest()
			->get();

		return ReviewResource::collection($reviews);
	}

	public function userIndex(Request $request, User $user)
	{
		$auth = $request->user();
		if (!$this->canViewUserReviews($auth, $user)) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$reviews = Review::where('subject_type', 'user')
			->where('subject_id', $user->id)
			->latest()
			->get();

		return ReviewResource::collection($reviews);
	}

	public function storeForProject(Request $request, Project $project)
	{
		$user = $request->user();
		if (!$this->canReviewProject($user, $project)) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$validated = $request->validate([
			'rating' => ['required', 'integer', 'min:1', 'max:5'],
			'comment' => ['nullable', 'string', 'max:2000'],
		]);

		$review = Review::create([
			'reviewer_id' => $user->id,
			'subject_type' => 'project',
			'subject_id' => $project->id,
			'rating' => $validated['rating'],
			'comment' => $validated['comment'] ?? null,
		]);

		return new ReviewResource($review);
	}

	public function storeForUser(Request $request, User $user)
	{
		$auth = $request->user();
		if (!$this->canReviewUser($auth, $user)) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$validated = $request->validate([
			'rating' => ['required', 'integer', 'min:1', 'max:5'],
			'comment' => ['nullable', 'string', 'max:2000'],
		]);

		$review = Review::create([
			'reviewer_id' => $auth->id,
			'subject_type' => 'user',
			'subject_id' => $user->id,
			'rating' => $validated['rating'],
			'comment' => $validated['comment'] ?? null,
		]);

		return new ReviewResource($review);
	}

	public function update(Request $request, Review $review)
	{
		$auth = $request->user();
		if ($review->reviewer_id !== $auth->id) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$validated = $request->validate([
			'rating' => ['sometimes', 'integer', 'min:1', 'max:5'],
			'comment' => ['nullable', 'string', 'max:2000'],
		]);

		$review->fill($validated);
		$review->save();

		return new ReviewResource($review);
	}

	public function destroy(Request $request, Review $review)
	{
		$auth = $request->user();
		if ($review->reviewer_id !== $auth->id && !$auth->isExecutive()) {
			return response()->json(['message' => 'Forbidden'], 403);
		}
		$review->delete();
		return response()->json(['message' => 'Deleted']);
	}

	private function canViewProjectReviews(User $auth, Project $project): bool
	{
		if ($auth->isExecutive()) {
			return true;
		}
		if ($auth->isAdvisorForProject($project->id)) {
			return true;
		}
		return $auth->isOnAnyTeamAssignedToProject($project->id);
	}

	private function canViewUserReviews(User $auth, User $target): bool
	{
		if ($auth->isExecutive()) {
		 return true;
		}
		if ($auth->id === $target->id) {
			return true;
		}
		// auth is manager of target on any team
		return $auth->managesUser($target->id);
	}

	private function canReviewProject(User $auth, Project $project): bool
	{
		if ($auth->isExecutive()) {
			// Execs can see but do not create reviews (design choice). Return false.
			return false;
		}
		if ($auth->isAdvisorForProject($project->id)) {
			return true;
		}
		return $auth->isOnAnyTeamAssignedToProject($project->id);
	}

	private function canReviewUser(User $auth, User $target): bool
	{
		if ($auth->isExecutive()) {
			return false;
		}
		// Allow reviews of teammates and manager/associate relationship within any shared team
		return $auth->sharesAnyTeamWith($target->id);
	}
}


