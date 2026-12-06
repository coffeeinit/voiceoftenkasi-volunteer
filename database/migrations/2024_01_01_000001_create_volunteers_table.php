<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->string('registration_id', 20)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('dob')->nullable();
            $table->string('email')->nullable();
            $table->string('blood_group', 5);
            $table->string('contact_no', 20);
            $table->string('whatsapp_no', 20);
            $table->string('qualification', 150);
            $table->string('occupation', 150);
            $table->string('address1', 200);
            $table->string('address2', 200)->nullable();
            $table->string('city', 100);
            $table->string('state', 100);
            $table->string('zip', 10);
            $table->string('donate', 10);
            $table->json('days');
            $table->json('interests');
            $table->text('motto');
            $table->string('travel_km', 20)->nullable();
            $table->json('preferred_locations')->nullable();
            $table->string('instagram', 200)->nullable();
            $table->string('facebook', 200)->nullable();
            $table->string('twitter', 200)->nullable();
            $table->string('linkedin', 200)->nullable();
            $table->string('social_repost', 200)->nullable();
            $table->string('photo')->nullable();
            $table->string('status', 10)->default('active')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteers');
    }
};
