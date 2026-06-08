<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commission_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('guide_id')->constrained('users')->onDelete('cascade');
            $table->decimal('package_split_percentage', 5, 2)->default(10.00); // travel agent percentage cut
            $table->decimal('retail_commission_percentage', 5, 2)->default(15.00); // retail / shopping sales commission percentage
            $table->string('status')->default('active'); // pending, active, terminated
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_agreements');
    }
};
