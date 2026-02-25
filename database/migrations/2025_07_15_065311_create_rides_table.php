<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('rides', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('driver_id');
        $table->string('first_name');
        $table->string('middle_name')->nullable();
        $table->string('last_name');
        $table->string('contact_number');
        $table->string('email');
        $table->string('car_model');
        $table->string('car_number_plate');
        $table->string('car_color');
        $table->string('from');
        $table->string('to');
        $table->string('pickup_point');
        $table->time('pickup_time');
        $table->date('travel_date');
        $table->decimal('fare', 8, 2);
        $table->integer('available_seats');
        $table->text('notes')->nullable();
        $table->timestamps();

        $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};
