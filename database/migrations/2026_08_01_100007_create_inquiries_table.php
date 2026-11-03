<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 24)->unique();
            $table->enum('type', ['quote', 'general', 'franchise', 'investor', 'support'])->default('quote');
            $table->string('company_name')->nullable();
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->string('origin_pincode', 6)->nullable();
            $table->string('destination_pincode', 6)->nullable();
            $table->enum('service_interest', ['ftl', 'ltl', 'express', 'air', 'rail', 'odc', 'warehousing', 'other'])->nullable();
            $table->decimal('approx_weight_kg', 10, 2)->nullable();
            $table->text('message')->nullable();
            $table->enum('status', ['new', 'in_progress', 'quoted', 'won', 'lost', 'closed'])->default('new')->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
