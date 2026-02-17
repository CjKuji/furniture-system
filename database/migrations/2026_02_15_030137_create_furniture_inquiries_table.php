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
        Schema::create('furniture_inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('image_path'); // Path to image in Supabase storage
            $table->string('furniture_type');
            $table->string('custom_type')->nullable(); // If user selects "other"
            $table->string('material');
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->integer('depth')->nullable();
            $table->string('color');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'processing', 'quoted', 'completed', 'rejected'])->default('pending');
            $table->timestamps();
            
            // Optional: Add indexes for faster queries
            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('furniture_inquiries');
    }
};