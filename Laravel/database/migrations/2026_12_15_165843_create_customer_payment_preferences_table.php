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
        Schema::create('customer_payment_preferences', function (Blueprint $table) {
            $table->char('user_id', 20)->primary();
            $table->enum('default_method_type', ['saved_method', 'cash_on_delivery'])
                ->default('cash_on_delivery');
            $table->char('default_payment_method_id', 20)->nullable();
            $table->boolean('cash_on_delivery_enabled')->default(true);
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')->on('users')->cascadeOnDelete();

            $table->foreign('default_payment_method_id')
                ->references('id')->on('customer_payment_methods')->nullOnDelete();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_payment_preferences');
    }
};
