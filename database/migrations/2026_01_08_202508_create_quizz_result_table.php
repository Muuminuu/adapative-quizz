<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quizz_result', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\QuizzSession::class)->constrained();
            $table->foreignIdFor(\App\Models\Question::class)->constrained();
            $table->foreignIdFor(\App\Models\Answer::class)->constrained();
            $table->boolean('score');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizz_result');
    }
};
