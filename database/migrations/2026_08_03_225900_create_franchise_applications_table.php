<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('franchise_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 24)->unique();
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->string('company_name')->nullable();
            $table->text('message');
            $table->enum('status', ['new', 'reviewing', 'contacted', 'approved', 'rejected', 'closed'])->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('franchise_applications');
    }
};
