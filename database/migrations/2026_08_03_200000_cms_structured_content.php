<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('client_logos', function (Blueprint $table) {
            $table->string('sector', 120)->nullable()->after('name');
            $table->string('domain', 180)->nullable()->after('website_url');
            $table->boolean('is_featured')->default(false)->after('is_active');
        });

        Schema::create('cms_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('group', 64)->index();
            $table->string('section', 64)->index();
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('body')->nullable();
            $table->string('icon', 80)->nullable();
            $table->string('image_path')->nullable();
            $table->string('link_url')->nullable();
            $table->string('metric', 64)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('frame', 32)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['group', 'section', 'sort_order']);
        });

        Schema::create('cms_block_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cms_block_id')->constrained('cms_blocks')->cascadeOnDelete();
            $table->text('body');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->nullable();
            $table->string('location')->nullable();
            $table->string('since')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('initials', 8)->nullable();
            $table->string('photo_path')->nullable();
            $table->text('body')->nullable();
            $table->json('highlights')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('career_openings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('location')->nullable();
            $table->string('dept', 80)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_openings');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('cms_block_lines');
        Schema::dropIfExists('cms_blocks');

        Schema::table('client_logos', function (Blueprint $table) {
            $table->dropColumn(['sector', 'domain', 'is_featured']);
        });
    }
};
