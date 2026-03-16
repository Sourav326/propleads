<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('subject')->nullable();
            $table->text('content')->nullable();
            $table->string('type')->default('broadcast'); // broadcast, drip, autoresponder
            $table->string('channel')->default('email'); // email, whatsapp, sms
            $table->json('filters')->nullable(); // lead filters/segments
            $table->json('schedule')->nullable(); // scheduling rules for drip campaigns
            $table->timestamp('scheduled_at')->nullable(); // when to send
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('total_recipients')->default(0);
            $table->integer('sent_count')->default(0);
            $table->integer('failed_count')->default(0);
            $table->integer('open_count')->default(0);
            $table->integer('click_count')->default(0);
            $table->integer('conversion_count')->default(0);
            $table->string('status')->default('draft'); // draft, scheduled, sending, paused, completed, cancelled
            $table->json('settings')->nullable(); // additional settings
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['company_id', 'status', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};