<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('lead_id')->constrained()->onDelete('cascade');
            $table->foreignId('property_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // assigned agent
            $table->dateTime('scheduled_at');
            $table->dateTime('reminded_at')->nullable();
            $table->string('status')->default('scheduled'); // scheduled, completed, cancelled, rescheduled, no_show
            $table->string('visit_type')->default('in_person'); // in_person, virtual
            $table->string('meeting_link')->nullable();
            $table->text('notes')->nullable();
            $table->text('feedback')->nullable();
            $table->integer('rating')->nullable();
            $table->dateTime('check_in_time')->nullable();
            $table->dateTime('check_out_time')->nullable();
            $table->boolean('reminder_sent_24h')->default(false);
            $table->boolean('reminder_sent_2h')->default(false);
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['company_id', 'status', 'scheduled_at']);
            $table->index(['lead_id']);
            $table->index(['property_id']);
            $table->index(['user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};