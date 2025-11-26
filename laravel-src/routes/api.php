<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\ReviewController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
	Route::get('/me', function (Request $request) {
		return $request->user();
	});

	// Executive-only management
	Route::middleware('abilities:exec')->group(function () {
		Route::post('/users', [AuthController::class, 'createUser']);

		Route::post('/teams', [TeamController::class, 'store']);
		Route::post('/teams/{team}/users', [TeamController::class, 'addUser']);

		Route::post('/projects', [ProjectController::class, 'store']);
		Route::post('/projects/{project}/teams', [ProjectController::class, 'attachTeam']);
		Route::post('/projects/{project}/advisors', [AdvisorController::class, 'store']);
	});

	// Reviews visibility and CRUD
	Route::get('/projects/{project}/reviews', [ReviewController::class, 'projectIndex']);
	Route::post('/projects/{project}/reviews', [ReviewController::class, 'storeForProject']);

	Route::get('/users/{user}/reviews', [ReviewController::class, 'userIndex']);
	Route::post('/users/{user}/reviews', [ReviewController::class, 'storeForUser']);

	Route::put('/reviews/{review}', [ReviewController::class, 'update']);
	Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);
});


