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
        Schema::create('odais', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['text', 'image']);
            $table->string('content')->nullable()->unique();
            $table->string('media_path')->nullable();
            $table->enum('state', ['Unused', 'Accepting','Voting','Closed'])->default('Unused');
            $table->dateTime('answer_start')->nullable();
            $table->dateTime('answer_deadline')->nullable();
            $table->dateTime('voting_deadline')->nullable();
            $table->timestamps();

           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('odais');
    }
};
