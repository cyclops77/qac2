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
        Schema::create('test_cases', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('feature_action_id');
            $table->text('precondition');
            $table->text('steps');
            $table->text('test_data');
            $table->text('expected_result');
            $table->text('actual_result')->nullable();
            $table->string('status')->comment('not test yet, done, error');
            $table->text('bug_attachment')->nullable();
            $table->date('bug_solved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_cases');
    }
};
