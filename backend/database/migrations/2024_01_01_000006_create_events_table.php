<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('venue');
            $table->date('date');
            $table->time('time');
            $table->decimal('ticket_price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->string('discount_code')->nullable();
            $table->integer('total_tickets');
            $table->integer('available_tickets');
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('category')->default('general');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
