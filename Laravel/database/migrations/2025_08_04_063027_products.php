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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('subcategory_id');
            $table->string('product_name');
            $table->string('description');
            $table->double('price');
            $table->integer('stock_quantity');
            $table->string('image_url')->nullable();
            $table->double('ratings')->nullable();
            $table->integer('previews')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
