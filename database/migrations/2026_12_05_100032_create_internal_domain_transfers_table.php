<?php

use App\Models\Dashboard\InternalDomainTransfer;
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
        Schema::create('internal_domain_transfers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('domain_id')
                ->constrained('domains')
                ->restrictOnDelete();

            $table->foreignId('sender_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('recipient_id')
                ->constrained('users')
                ->restrictOnDelete();

            // pending, completed, rejected, cancelled
            $table->string('status')->default(InternalDomainTransfer::STATUS_PENDING);

            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(['domain_id', 'status']);
            $table->index(['recipient_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_domain_transfers');
    }
};
