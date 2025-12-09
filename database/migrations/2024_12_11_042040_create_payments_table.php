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
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('paymentid');
            $table->unsignedBigInteger('bookingid')->nullable();
            $table->index('bookingid');
            $table->foreign('bookingid')->references('bookingid')->on('bookings')->onDelete('cascade');
            $table->bigInteger('totalamount');
            $table->string('status');
            $table->date('paymentdate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
