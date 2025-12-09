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
        Schema::create('feedback', function (Blueprint $table) {
            $table->bigIncrements('feedbackid');



            $table->string('feedback');
            $table->unsignedBigInteger('bookingid')->nullable();
            $table->index('bookingid');
            $table->foreign('bookingid')
                ->references('bookingid')
                ->on('bookings')
                ->onDelete('cascade');
            $table->date('feedbackdate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
