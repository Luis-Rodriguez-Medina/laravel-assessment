<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
	public function login(Request $request)
	{
		$validated = $request->validate([
			'email' => ['required', 'email'],
			'password' => ['required'],
		]);

		$user = User::where('email', $validated['email'])->first();
		if (!$user || !Hash::check($validated['password'], $user->password)) {
			return response()->json(['message' => 'Invalid credentials'], 422);
		}

		$abilities = [];
		if ($user->isExecutive()) {
			$abilities[] = 'exec';
		}

		$token = $user->createToken('api-token', $abilities)->plainTextToken;

		return response()->json([
			'token' => $token,
			'user' => [
				'id' => $user->id,
				'name' => $user->name,
				'email' => $user->email,
				'global_role' => $user->global_role,
			],
		]);
	}

	public function createUser(Request $request)
	{
		// Additional gate: ensure caller is executive (in addition to abilities:exec route)
		if (!$request->user()->isExecutive()) {
			return response()->json(['message' => 'Forbidden'], 403);
		}

		$validated = $request->validate([
			'name' => ['required', 'string', 'max:255'],
			'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
			'password' => ['required', 'string', 'min:6'],
			'global_role' => ['nullable', Rule::in(['executive'])],
		]);

		$user = new User();
		$user->name = $validated['name'];
		$user->email = $validated['email'];
		$user->password = Hash::make($validated['password']);
		$user->global_role = $validated['global_role'] ?? null;
		$user->save();

		return response()->json([
			'message' => 'User created',
			'user' => [
				'id' => $user->id,
				'name' => $user->name,
				'email' => $user->email,
				'global_role' => $user->global_role,
			],
		], 201);
	}
}


