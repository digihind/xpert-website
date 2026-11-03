<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consignments', function (Blueprint $table) {
            $table->id();
            $table->string('awb_number', 32)->unique();
            $table->string('lr_number', 32)->nullable()->index();
            $table->enum('service_type', ['ftl', 'ltl', 'express', 'air', 'rail', 'odc', 'warehousing'])->default('ltl');
            $table->enum('status', [
                'booked',
                'picked_up',
                'in_transit',
                'at_hub',
                'out_for_delivery',
                'delivered',
                'rto',
                'on_hold',
                'cancelled',
            ])->default('booked')->index();

            $table->string('origin_pincode', 6);
            $table->string('destination_pincode', 6);
            $table->string('origin_city')->nullable();
            $table->string('destination_city')->nullable();

            $table->string('shipper_name');
            $table->string('shipper_phone', 20)->nullable();
            $table->string('shipper_address')->nullable();
            $table->string('consignee_name');
            $table->string('consignee_phone', 20)->nullable();
            $table->string('consignee_address')->nullable();

            $table->decimal('actual_weight_kg', 10, 3)->nullable();
            $table->decimal('volumetric_weight_kg', 10, 3)->nullable();
            $table->decimal('chargeable_weight_kg', 10, 3)->nullable();
            $table->unsignedInteger('pieces')->default(1);
            $table->text('contents')->nullable();
            $table->decimal('declared_value', 12, 2)->nullable();

            $table->foreignId('current_hub_id')->nullable()->constrained('hubs')->nullOnDelete();
            $table->string('current_location')->nullable();
            $table->string('pod_path')->nullable();
            $table->timestamp('booked_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('expected_delivery_at')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('client_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['origin_pincode', 'destination_pincode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consignments');
    }
};
