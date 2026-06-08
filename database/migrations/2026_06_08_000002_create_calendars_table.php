<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guide_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->string('status')->default('available'); // available, blocked, booked
            $table->timestamps();

            $table->unique(['guide_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendars');
    }
};
