<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itinerary_segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->unsignedInteger('segment_order');
            $table->string('transport_type', 30); // flight, train, bus, tram, metro, walk, other
            $table->string('from_name');
            $table->string('to_name');
            $table->string('provider')->nullable();
            $table->dateTime('departure_at')->nullable();
            $table->dateTime('arrival_at')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('currency', 3)->nullable();
            $table->text('booking_url')->nullable();
            $table->string('data_source', 20)->default('manual'); // manual or api
            $table->json('details')->nullable();
            $table->timestamps();
            $table->index(['plan_id', 'segment_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itinerary_segments');
    }
};
