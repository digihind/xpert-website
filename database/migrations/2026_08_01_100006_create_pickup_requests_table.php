<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 24)->unique();
            $table->string('company_name')->nullable();
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone', 20);
            $table->string('origin_pincode', 6);
            $table->string('destination_pincode', 6)->nullable();
            $table->string('pickup_address');
            $table->string('city')->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time_slot', 32)->nullable();
            $table->enum('service_type', ['ftl', 'ltl', 'express', 'air', 'odc', 'warehousing'])->default('ltl');
            $table->decimal('approx_weight_kg', 10, 2)->nullable();
            $table->unsignedInteger('pieces')->nullable();
            $table->text('cargo_description')->nullable();
            $table->enum('status', ['new', 'contacted', 'scheduled', 'completed', 'cancelled'])->default('new')->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_requests');
    }
};
