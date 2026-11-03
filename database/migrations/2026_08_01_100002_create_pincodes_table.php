<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pincodes', function (Blueprint $table) {
            $table->id();
            $table->string('pincode', 6)->unique();
            $table->string('office_name')->nullable();
            $table->string('city');
            $table->string('district')->nullable();
            $table->string('state', 64);
            $table->enum('region', ['north', 'south', 'east', 'west', 'central', 'northeast'])->nullable();
            $table->boolean('is_serviceable')->default(true);
            $table->boolean('surface_enabled')->default(true);
            $table->boolean('express_enabled')->default(true);
            $table->boolean('air_enabled')->default(false);
            $table->foreignId('hub_id')->nullable()->constrained('hubs')->nullOnDelete();
            $table->timestamps();

            $table->index(['city', 'state']);
            $table->index('is_serviceable');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pincodes');
    }
};
