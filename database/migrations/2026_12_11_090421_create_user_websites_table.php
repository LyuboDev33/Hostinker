<?php

use App\Models\Dashboard\UserWebsite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_websites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('domain_id')
                ->unique()
                ->constrained('domains')
                ->restrictOnDelete();

            $table->foreignId('user_hosting_id')
                ->constrained('user_hosting')
                ->restrictOnDelete();

            $table->string('type');
            $table->string('status')->default(UserWebsite::STATUS_PENDING);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_websites');
    }
};
