<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->text('lead')->nullable()->after('excerpt');
            $table->json('offerings')->nullable()->after('features');
            $table->json('highlights')->nullable()->after('offerings');
            $table->json('body_paragraphs')->nullable()->after('body');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['lead', 'offerings', 'highlights', 'body_paragraphs']);
        });
    }
};
