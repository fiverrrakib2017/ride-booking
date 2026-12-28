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
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->string('ride_code', 32)->unique();
            $table->string('client_request_key', 64)->unique();

            $table->unsignedBigInteger('passenger_id');
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->unsignedInteger('vehicle_type_id');

            $table->string('pickup_address', 255);
            $table->decimal('pickup_lat', 10, 7);
            $table->decimal('pickup_lng', 10, 7);

            $table->string('dropoff_address', 255);
            $table->decimal('dropoff_lat', 10, 7);
            $table->decimal('dropoff_lng', 10, 7);

            $table->decimal('distance_km', 6, 2);
            $table->unsignedInteger('duration_min');

            $table->decimal('base_fare', 10, 2);
            $table->decimal('distance_fare', 10, 2);
            $table->decimal('time_fare', 10, 2);
            $table->decimal('estimated_fare', 10, 2);
            $table->decimal('final_fare', 10, 2)->nullable();

            $table->enum('payment_method', ['cash', 'bkash', 'nagad', 'piprapay'])->default('cash');
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
            $table->enum('status', ['quoted', 'searching', 'accepted', 'ongoing', 'completed', 'cancelled'])
                  ->default('quoted');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('passenger_id', 'fk_rides_passenger')
                  ->references('id')->on('users');

            $table->foreign('driver_id', 'fk_rides_driver')
                  ->references('id')->on('users');

            $table->foreign('vehicle_type_id', 'fk_rides_vehicle')
                  ->references('id')->on('vehicle_types');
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
