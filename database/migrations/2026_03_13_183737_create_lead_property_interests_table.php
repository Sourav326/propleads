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
        Schema::create('lead_property_interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->onDelete('cascade');
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->string('interest_level')->default('medium'); // high, medium, low
            $table->text('notes')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamps();
            
            // Prevent duplicate entries
            $table->unique(['lead_id', 'property_id']);
            
            // Add indexes for better performance
            $table->index('interest_level');
            $table->index('viewed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_property_interests');
    }
};