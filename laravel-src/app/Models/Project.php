<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
	use HasFactory;

	protected $fillable = ['name', 'description'];

	public function teams(): BelongsToMany
	{
		return $this->belongsToMany(Team::class)->withTimestamps();
	}

	public function advisors(): BelongsToMany
	{
		return $this->belongsToMany(User::class, 'project_advisors')->withTimestamps();
	}
}


