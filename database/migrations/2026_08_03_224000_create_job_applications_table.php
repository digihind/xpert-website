<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 24)->unique();
            $table->foreignId('career_opening_id')->nullable()->constrained('career_openings')->nullOnDelete();
            $table->string('position_title');
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->text('message')->nullable();
            $table->string('resume_path');
            $table->string('resume_original_name')->nullable();
            $table->enum('status', ['new', 'reviewing', 'shortlisted', 'rejected', 'hired'])->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
