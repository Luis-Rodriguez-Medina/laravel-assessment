<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
	public function toArray($request)
	{
		$user = $request->user();
		$includeReviewer = $user && $user->isExecutive();

		return [
			'id' => $this->id,
			'subject_type' => $this->subject_type,
			'subject_id' => $this->subject_id,
			'rating' => $this->rating,
			'comment' => $this->comment,
			'reviewer' => $includeReviewer ? [
				'id' => $this->reviewer->id,
				'name' => $this->reviewer->name,
				'email' => $this->reviewer->email,
			] : null,
			'created_at' => $this->created_at,
			'updated_at' => $this->updated_at,
		];
	}
}


