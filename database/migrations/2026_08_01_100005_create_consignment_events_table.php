<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consignment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consignment_id')->constrained()->cascadeOnDelete();
            $table->string('status', 40);
            $table->string('location')->nullable();
            $table->foreignId('hub_id')->nullable()->constrained('hubs')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->boolean('notify_sms')->default(false);
            $table->boolean('notify_email')->default(false);
            $table->timestamp('event_at');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['consignment_id', 'event_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consignment_events');
    }
};
