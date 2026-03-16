<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coaching_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('agent_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('manager_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('agenda')->nullable();
            $table->dateTime('scheduled_at');
            $table->integer('duration')->default(30); // minutes
            $table->string('status')->default('scheduled'); // scheduled, completed, cancelled, rescheduled
            $table->string('meeting_link')->nullable();
            $table->string('location')->nullable(); // online, office, etc.
            $table->text('notes')->nullable();
            $table->text('feedback')->nullable();
            $table->integer('rating')->nullable();
            $table->json('topics')->nullable(); // Areas to cover
            $table->json('action_items')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
            
            $table->index(['agent_id', 'status', 'scheduled_at']);
            $table->index(['manager_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coaching_sessions');
    }
};