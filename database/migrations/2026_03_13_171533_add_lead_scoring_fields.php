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
        Schema::table('leads', function (Blueprint $table) {
            // Lead scoring
            $table->integer('lead_score')->default(0)->after('notes');
            $table->string('lead_source_category')->nullable()->after('source');
            
            // Property preferences
            $table->string('property_type')->nullable()->after('preferred_location');
            $table->integer('min_bedrooms')->nullable()->after('property_type');
            $table->integer('max_bedrooms')->nullable()->after('min_bedrooms');
            $table->decimal('min_budget', 15, 2)->nullable()->after('budget');
            $table->decimal('max_budget', 15, 2)->nullable()->after('min_budget');
            
            // Timeline
            $table->string('purchase_timeline')->nullable()->after('max_budget'); // immediate, 1-3months, 3-6months, 6-12months, just browsing
            $table->timestamp('last_contacted_at')->nullable()->after('purchase_timeline');
            $table->integer('contact_attempts')->default(0)->after('last_contacted_at');
            
            // Tags for better filtering
            $table->json('tags')->nullable()->after('contact_attempts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'lead_score', 'lead_source_category', 'property_type', 
                'min_bedrooms', 'max_bedrooms', 'min_budget', 'max_budget',
                'purchase_timeline', 'last_contacted_at', 'contact_attempts', 'tags'
            ]);
        });
    }
};
