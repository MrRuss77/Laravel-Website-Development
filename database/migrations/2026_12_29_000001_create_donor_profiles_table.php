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
        Schema::create('donor_profiles', function (Blueprint $table) {
            $table->id();

            // unique(): one user can have only one donor profile.
            // cascadeOnDelete(): deleting the user also deletes the profile.
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']);
            $table->string('phone', 20);
            $table->string('city', 100);
            $table->boolean('availability')->default(true);
            $table->timestamps();

            // Speeds up searching for available donors by blood group and city.
            $table->index(['blood_group', 'city', 'availability']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donor_profiles');
    }
};
