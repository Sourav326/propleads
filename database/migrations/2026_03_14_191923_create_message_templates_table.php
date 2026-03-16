<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('subject')->nullable(); // For email
            $table->text('content');
            $table->text('plain_text')->nullable(); // Plain text version
            $table->json('variables')->nullable(); // Available variables
            $table->string('channel')->default('email'); // email, whatsapp, sms
            $table->string('category')->nullable(); // promotional, transactional, etc.
            $table->string('language')->default('en');
            $table->boolean('is_active')->default(true);
            $table->json('settings')->nullable(); // template settings
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['company_id', 'category', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_templates');
    }
};