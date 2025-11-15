<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('email');
            $table->string('phone');
            $table->date('booking_date');
            $table->time('booking_time')->default('09:00:00');
            $table->string('package')->default('studio');
            $table->text('special_requests')->nullable();
            $table->enum('status', ['new', 'confirmed', 'photo_session_done', 'photos_ready', 'photos_sent', 'completed'])->default('new');
            $table->string('photo_link')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'booking_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};