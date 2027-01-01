<?php

use App\Models\Domain;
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
        Schema::create('domains', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->boolean('is_active')->default(false);

            $table->string('domain_name')->unique();

            $table->integer('price');
            $table->integer('period_in_years');

            $table->boolean('is_domain_locked')->default(true);

            $table->boolean('is_used')->default(false);

            $table->dateTime('registered_at')->nullable();
            $table->dateTime('expires_at')->nullable();

            /** Stripe automatic renewal information */
            $table->boolean('auto_renew')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('domains');
    }
};
