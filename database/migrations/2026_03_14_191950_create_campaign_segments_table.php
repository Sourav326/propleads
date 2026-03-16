<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('rules'); // Segment rules/filters
            $table->integer('lead_count')->default(0);
            $table->boolean('is_dynamic')->default(true); // Dynamic or static segment
            $table->timestamp('last_calculated_at')->nullable();
            $table->timestamps();
            
            $table->index(['company_id', 'is_dynamic']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_segments');
    }
};