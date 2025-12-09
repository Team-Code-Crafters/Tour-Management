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
        Schema::create('bookings', function (Blueprint $table) {
            $table->bigIncrements('bookingid');
            $table->unsignedBigInteger('customerid')->nullable();
            $table->index('customerid');
            $table->foreign('customerid')->references('customerid')->on('customers')->onDelete('cascade');

            $table->unsignedBigInteger('packageid')->nullable();
            $table->index('packageid');
            $table->foreign('packageid')->references('packageid')->on('packages')->onDelete('cascade');

            $table->date('tourdate');
            $table->date('bookingdate');
            $table->bigInteger('numberofpersons');
            $table->bigInteger('totalamount');
            $table->string('remark');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
