<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('bio')->nullable();
            $table->string('license_number')->nullable();
            $table->boolean('motac_verified')->default(false);
            $table->boolean('verified_badge')->default(false);
            $table->json('languages')->nullable();
            $table->json('niches')->nullable();
            $table->decimal('base_daily_rate', 10, 2)->default(250.00);
            $table->decimal('hourly_overtime_rate', 10, 2)->default(50.00);
            $table->string('location')->default('Kuala Lumpur');
            $table->string('profile_photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_profiles');
    }
};
