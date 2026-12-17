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
        Schema::create('user_databases', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('user_website_id')
                ->constrained('user_websites')
                ->restrictOnDelete();

            $table->string('database_name', 64);
            $table->string('database_username', 32);
            $table->text('database_password');

            $table->timestamps();

            $table->unique(['user_website_id', 'database_name']);
            $table->unique(['user_website_id', 'database_username']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_databases');
    }
};
