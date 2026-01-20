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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('odai_id')->constrained()->cascadeOnDelete();
            $table->foreignId('answer_id')->constrained();
            $table->foreignId('vote_user_id')->references('id')->on('users');
            $table->enum('gender', ['m', 'f']);
            $table->enum('voter_age_zone', ['a','b','c','d','e','f','g','h','i']);
            $table->tinyInteger('point')->unsigned()->default(0);
            $table->timestamps();

           
            $table->unique(['answer_id', 'vote_user_id']); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
