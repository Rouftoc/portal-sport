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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            $table->string('team_a_name');
            $table->string('team_b_name');
            $table->string('team_a_logo')->nullable(); 
            $table->string('team_b_logo')->nullable(); 

            $table->dateTime('match_datetime'); 
            $table->string('venue')->nullable(); 
            $table->string('competition')->nullable(); 

            $table->string('status')->default('upcoming'); 
            $table->integer('score_a')->nullable();
            $table->integer('score_b')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
