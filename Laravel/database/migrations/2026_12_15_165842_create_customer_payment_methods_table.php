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
        Schema::create('customer_payment_methods', function (Blueprint $table) {
            $table->char('id', 20)->primary();
            $table->char('user_id', 20);
        
            $table->enum('type', ['mobile_money', 'credit_card']);
            $table->string('provider', 50);
            $table->string('provider_method_ref', 255)->nullable();
        
            // Display details only; never store full card numbers or CVVs.
            $table->string('brand', 40)->nullable();
            $table->char('last_four', 4)->nullable();
            $table->text('phone_encrypted')->nullable();
            $table->string('account_holder_name')->nullable();
            $table->unsignedTinyInteger('expiry_month')->nullable();
            $table->unsignedSmallInteger('expiry_year')->nullable();
            $table->string('nickname', 60)->nullable();
        
            $table->enum('status', ['pending', 'active', 'disabled'])->default('pending');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        
            $table->foreign('user_id')
                ->references('id')->on('users')->cascadeOnDelete();
        
            $table->index(['user_id', 'type', 'status']);
        });    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_payment_methods');
    }
};
