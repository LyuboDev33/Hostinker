<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domain_transfers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('domain_name', 253);
            $table->decimal('price', 10, 2);
            $table->string('currency', 3)->default('eur');

            $table->boolean('is_paid')->default(false);

            $table->string('stripe_checkout_session_id')->nullable()->unique();
            $table->string('stripe_payment_intent_id')->nullable()->unique();
            $table->uuid('checkout_attempt_id')->nullable()->unique();

            $table->timestamp('paid_at')->nullable();

            $table->string('status')->default('pending_payment');

            $table->timestamps();

            $table->unique(['user_id', 'domain_name']);
            $table->index(['user_id', 'is_paid']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domain_transfers');
    }
};
