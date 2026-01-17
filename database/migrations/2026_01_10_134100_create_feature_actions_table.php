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
        Schema::create('feature_actions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('feature_id');
            $table->string('name');
            $table->text('desc')->comment('digunakan untuk title definition');;
            $table->text('manual_book')->comment('digunakan untuk manual book descs');;
            $table->tinyInteger('shown_data')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feature_actions');
    }
};
