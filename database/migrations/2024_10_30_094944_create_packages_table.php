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
        Schema::create('packages', function (Blueprint $table) {
            $table->bigIncrements('packageid');
            $table->string('packagename');
            $table->integer('noofpersons');
            $table->integer('amount');
            $table->string('description');
            $table->string('destination');
            $table->string('food');
            $table->string('stay');
            $table->string('packageimage');
            $table->unsignedBigInteger('locationid')->nullable();
            $table->index('locationid');
            $table->foreign('locationid')->references('locationid')->on('locations')->onDelete('cascade');
            $table->unsignedBigInteger('categoryid')->nullable();
            $table->index('categoryid');
            $table->foreign('categoryid')
            ->references('categoryid')
            ->on('categories')
            ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
