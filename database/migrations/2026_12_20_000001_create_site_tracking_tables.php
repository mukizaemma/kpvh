<?php

use App\Models\Reservation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_events', function (Blueprint $table) {
            $table->id();
            $table->date('day'); // Kigali date
            $table->string('type', 30);
            $table->string('visit_id', 32);
            $table->string('visitor', 32); // anonymous, changes every day
            $table->string('path', 190)->nullable();
            $table->string('detail', 100)->nullable();
            $table->string('source', 100)->nullable();
            $table->string('device', 10)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['day', 'type']);
            $table->index('visit_id');
        });

        Schema::create('booking_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('visit_id', 32)->nullable()->index();
            $table->string('names')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('room')->nullable();
            $table->string('date_in', 20)->nullable();
            $table->string('date_out', 20)->nullable();
            $table->text('problem');
            $table->unsignedInteger('tries')->default(1);
            $table->unsignedBigInteger('reservation_id')->nullable(); // set when the guest got through later
            $table->timestamp('contacted_at')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });

        Reservation::ensureStorage();
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_attempts');
        Schema::dropIfExists('site_events');
        Schema::table('reservations', fn (Blueprint $table) => $table->dropColumn('whatsapp_opened_at'));
    }
};
