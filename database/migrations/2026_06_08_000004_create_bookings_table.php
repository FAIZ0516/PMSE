<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('traveler_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('guide_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('agreement_id')->nullable()->constrained('commission_agreements')->onDelete('set null');
            $table->date('tour_date');
            $table->integer('hours')->default(8);
            $table->integer('party_size')->default(1);
            $table->string('destination')->default('Local'); // Local, Singapore, Thailand
            $table->string('status')->default('pending'); // pending, confirmed, completed, cancelled
            $table->decimal('base_price', 10, 2);
            $table->decimal('overtime_price', 10, 2)->default(0.00);
            $table->decimal('cross_border_surcharge', 10, 2)->default(0.00);
            $table->decimal('total_price', 10, 2);
            $table->decimal('deposit_paid', 10, 2)->default(0.00);
            $table->decimal('cancellation_payout', 10, 2)->default(0.00);
            $table->string('payment_status')->default('unpaid'); // unpaid, deposit_paid, fully_paid, refunded, paid_to_guide
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
