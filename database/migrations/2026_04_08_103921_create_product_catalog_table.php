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
        Schema::create('Product_Catalog', function (Blueprint $table) {
            // Using student-professional naming: Product_ID
            $table->id('Product_ID');

            // Product Details
            $table->string('Product_Name');
            $table->text('Description');
            $table->string('Category'); // e.g., Sanitization, Mobility, Nutrition

            // Financials & Gamification
            $table->decimal('Price', 8, 2); // Handles up to 999,999.99
            $table->integer('Points_Value'); // Points a caregiver earns for buying this

            // Inventory Management
            $table->integer('Stock_Count')->default(0);
            $table->string('Image_Path')->nullable(); // Store the filename of the product photo

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Product_Catalog');
    }
};
