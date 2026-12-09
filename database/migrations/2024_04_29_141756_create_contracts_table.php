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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // Clé étrangère
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('date_d')->nullable();
            $table->string('date_f')->nullable();
            $table->string('document')->nullable();
            $table->unsignedBigInteger('employer_id')->nullable(); // Clé étrangère
            $table->foreign('employer_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
