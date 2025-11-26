<?php

namespace App\Models;

// NOTE: This file is intended to replace the default Laravel User model when copied into server/app/Models/User.php

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
	use HasApiTokens, HasFactory, Notifiable;

	protected $fillable = [
		'name',
		'email',
		'password',
		'global_role',
	];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $casts = [
		'email_verified_at' => 'datetime',
		'password' => 'hashed',
	];

	public function teams(): BelongsToMany
	{
		return $this->belongsToMany(Team::class)->withPivot('role')->withTimestamps();
	}

	public function isExecutive(): bool
	{
		return $this->global_role === 'executive';
	}

	public function isAdvisorForProject(int $projectId): bool
	{
		return \DB::table('project_advisors')
			->where('project_id', $projectId)
			->where('user_id', $this->id)
			->exists();
	}

	public function isOnAnyTeamAssignedToProject(int $projectId): bool
	{
		return \DB::table('project_team')
			->join('team_user', 'project_team.team_id', '=', 'team_user.team_id')
			->where('project_team.project_id', $projectId)
			->where('team_user.user_id', $this->id)
			->exists();
	}

	public function managesUser(int $userId): bool
	{
		return \DB::table('team_user as tm')
			->join('team_user as tu', 'tm.team_id', '=', 'tu.team_id')
			->where('tm.user_id', $this->id)
			->where('tm.role', 'manager')
			->where('tu.user_id', $userId)
			->exists();
	}

	public function sharesAnyTeamWith(int $userId): bool
	{
		return \DB::table('team_user as a')
			->join('team_user as b', 'a.team_id', '=', 'b.team_id')
			->where('a.user_id', $this->id)
			->where('b.user_id', $userId)
			->exists();
	}
}


