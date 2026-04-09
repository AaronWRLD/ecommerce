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
        Schema::create('Loyalty_Ledger', function (Blueprint $table) {
            // The Unique ID for each entry
            $table->id('Ledger_ID');

            // Foreign Key: Links to the User_ID in your User_Accounts table
            $table->unsignedBigInteger('User_ID');

            // Ledger Details
            $table->integer('Points_Change'); // +50 for buying, -100 for redeeming
            $table->string('Activity_Type');  // e.g., 'Purchase' or 'Reward'
            $table->string('Description');    // e.g., 'Bought Hand Sanitizer'

            // Timestamps: This tells you WHEN the points were earned
            $table->timestamps();

            // The Connection: This ensures points always belong to a real user
            $table->foreign('User_ID')->references('User_ID')->on('User_Accounts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Loyalty_Ledger');
    }
};
