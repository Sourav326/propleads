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
        Schema::table('properties', function (Blueprint $table) {
            if (!Schema::hasColumn('properties', 'views_count')) {
                $table->integer('views_count')->default(0)->after('featured');
            }
            // Add inquiries_count if it doesn't exist
            if (!Schema::hasColumn('properties', 'inquiries_count')) {
                $table->integer('inquiries_count')->default(0)->after('views_count');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['views_count', 'inquiries_count']);
        });
    }
};
