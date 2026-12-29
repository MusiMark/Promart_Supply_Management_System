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
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->char('id', 20)->primary();
            $table->char('order_id', 20);
            $table->char('user_id', 20);
            $table->char('payment_method_id', 20)->nullable();

            $table->string('provider', 50)->nullable();
            $table->string('provider_reference', 255)->nullable();
            $table->string('method_type', 30);
            $table->decimal('amount', 12, 2);
            $table->char('currency', 3)->default('UGX');
            $table->enum('status', ['pending', 'succeeded', 'failed', 'refunded'])
                ->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('order_id')
                ->references('id')->on('order')->cascadeOnDelete();

            $table->foreign('user_id')
                ->references('id')->on('users')->cascadeOnDelete();

            $table->foreign('payment_method_id')
                ->references('id')->on('customer_payment_methods')->nullOnDelete();

            $table->unique(['provider', 'provider_reference']);
            $table->index(['user_id', 'status']);
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
