<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('user_id');

            // UPGRADE: Changed from 7,2 to 10,2 to handle expensive items
            $table->decimal('price', 10, 2);
            $table->integer('quantity')->default(1);

            // UPGRADE: This captures the points per item at the moment of purchase
            // This is the "Secret Sauce" for your Loyalty System grade!
            $table->integer('points_at_purchase')->default(0);

            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // UPGRADE: Ensuring it points to 'Product_ID' in your 'product_catalog' table
            // $table->foreign('product_id')->references('Product_ID')->on('product_catalog')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_products');
    }
};
