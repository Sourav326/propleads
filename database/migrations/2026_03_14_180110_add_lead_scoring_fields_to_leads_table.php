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
            $table->timestamp('last_scored_at')->nullable()->after('lead_score');
            $table->integer('email_opens')->default(0)->after('contact_attempts');
            $table->integer('link_clicks')->default(0)->after('email_opens');
            $table->timestamp('last_active_at')->nullable()->after('link_clicks');
            // Qualification status
            $table->string('qualification_status')->nullable()->after('tags'); // hot, warm, cold, qualified, unqualified
            $table->timestamp('qualified_at')->nullable()->after('qualification_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'last_scored_at', 'email_opens', 'link_clicks',
                'last_active_at', 'qualification_status', 'qualified_at'
            ]);
        });
    }
};
