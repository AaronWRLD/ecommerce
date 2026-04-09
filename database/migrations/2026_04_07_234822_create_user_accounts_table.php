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
        Schema::create('User_Accounts', function (Blueprint $table) {
            // Primary Key
            $table->id('User_ID');

            // Core Identity Fields (Split for professional data handling)
            $table->string('Firstname');
            $table->string('Lastname');
            $table->string('Email_Address')->unique();
            $table->string('Password_Hash');
            $table->string('Contact_Number');
            $table->text('Home_Address');

            // Caregiver Specific Logic
            $table->string('Relationship_To_Patient');
            $table->string('Patient_Setting'); // Residential or Elderly Home
            $table->string('Home_Name')->nullable(); // Only filled if setting is Elderly Home
            $table->string('Home_Location')->nullable();

            // Gamification & Security Features
            $table->integer('Current_Loyalty_Points')->default(0);
            $table->enum('Account_Status', ['Active', 'Flagged'])->default('Active');

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('User_Accounts');
    }
};
