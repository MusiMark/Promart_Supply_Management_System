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
        Schema::create('customers', function (Blueprint $table) {
            $table->char('id',20)->primary();
            $table->string('phone')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->char('primary_address_id', 20)->nullable()->index();
            $table->text('bio')->nullable();

            // Enums
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->enum('age_group', ['18-25', '26-35', '36-45', '46-55', '56-65', '65+'])->nullable();
            $table->enum('income_bracket', ['low', 'middle-low', 'middle', 'middle-high', 'high', 'prefer-not-to-say'])->nullable();
            $table->enum('purchase_frequency', ['weekly', 'monthly', 'quarterly', 'yearly', 'occasional'])->nullable();

            

            // shopping_preferences with JSON validation
            $table->longText('shopping_preferences')->nullable();
            
            $table->timestamps();
            $table->foreign('id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('primary_address_id')->references('id')->on('address')->nullOnDelete();
        });

        Schema::create('address', function (Blueprint $table) {
            $table->char('id',20)->primary();
            $table->char('user_id', 20);
            $table->string('label')->default('Home');
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('country')->nullable(); 
            $table->string('zipcode')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
        Schema::dropIfExists('customers');
    }
};
