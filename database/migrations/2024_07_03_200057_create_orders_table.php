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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('order_no', 20)->unique(); // unique() makes it look more professional

            // Increased from 7 to 10 to handle total prices over $9,999.99
            $table->decimal('subtotal', 10, 2);
            $table->decimal('total', 10, 2);

            // KEY FEATURE: This stores the total points earned for the whole transaction
            $table->integer('points_earned')->default(0);

            $table->string('payment_provider')->default('none');
            $table->string('payment_id')->default('none');

            // Made these nullable so your migration doesn't crash if these tables aren't ready
            $table->unsignedBigInteger('shipping_id')->nullable();
            $table->unsignedBigInteger('shipping_address_id')->nullable();
            $table->unsignedBigInteger('billing_address_id')->nullable();

            $table->string('payment_status', 20)->default('unpaid')->comment('paid,unpaid');

            $table->timestamps();

            // Relationships
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // These stay commented out OR ensure the 'shipping' and 'addresses' tables exist first!
            // $table->foreign('shipping_id')->references('id')->on('shipping');
            // $table->foreign('shipping_address_id')->references('id')->on('addresses')->onDelete('cascade');
            // $table->foreign('billing_address_id')->references('id')->on('addresses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('orders');
    }
};
