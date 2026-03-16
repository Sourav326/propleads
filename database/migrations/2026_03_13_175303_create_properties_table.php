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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('property_type'); // apartment, house, commercial, land
            $table->string('transaction_type'); // sale, rent
            $table->decimal('price', 15, 2);
            $table->string('currency')->default('USD');
            $table->string('location');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('country')->default('US');
            $table->string('zip_code')->nullable();
            $table->decimal('area', 10, 2)->nullable(); // sq ft
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('parking_spots')->nullable();
            $table->json('amenities')->nullable();
            $table->json('images')->nullable();
            $table->string('video_url')->nullable();
            $table->string('status')->default('available'); // available, sold, rented
            $table->boolean('featured')->default(false);
            $table->timestamps();
            
            $table->index(['company_id', 'status', 'property_type']);
            $table->index(['city', 'price']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
