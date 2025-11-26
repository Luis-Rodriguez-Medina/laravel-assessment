<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('reviews', function (Blueprint $table) {
			$table->id();
			$table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
			$table->string('subject_type'); // 'project' | 'user'
			$table->unsignedBigInteger('subject_id');
			$table->unsignedTinyInteger('rating'); // 1..5
			$table->text('comment')->nullable();
			$table->timestamps();
			$table->index(['subject_type', 'subject_id']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('reviews');
	}
};


