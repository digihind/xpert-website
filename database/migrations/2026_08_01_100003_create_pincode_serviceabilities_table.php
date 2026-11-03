<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pincode_serviceabilities', function (Blueprint $table) {
            $table->id();
            $table->string('origin_pincode', 6);
            $table->string('destination_pincode', 6);
            $table->enum('service_type', ['surface', 'express', 'air', 'rail', 'multimodal'])->default('surface');
            $table->unsignedTinyInteger('tat_days');
            $table->decimal('base_rate_per_kg', 10, 2)->nullable();
            $table->decimal('min_charge', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(
                ['origin_pincode', 'destination_pincode', 'service_type'],
                'pincode_service_unique'
            );
            $table->index('origin_pincode');
            $table->index('destination_pincode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pincode_serviceabilities');
    }
};
