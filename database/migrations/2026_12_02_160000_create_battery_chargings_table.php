<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('battery_chargings', function (Blueprint $table) {
            $table->id();
            $table->string('token_no', 30)->unique();
            $table->string('customer_type', 20)->default('walkin'); // walkin | customer
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name');
            $table->string('customer_phone', 40)->nullable();
            $table->string('battery_name');
            $table->unsignedInteger('qty')->default(1);
            $table->string('serial_no', 100)->nullable();
            $table->string('condition_notes')->nullable();
            $table->decimal('charging_fee', 12, 2)->default(0);
            $table->decimal('services_total', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('net_total', 12, 2)->default(0);
            $table->decimal('advance_paid', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('balance_amount', 12, 2)->default(0);
            $table->string('status', 30)->default('on_charging'); // received, on_charging, ready, delivered, dead
            $table->dateTime('received_at')->nullable();
            $table->dateTime('expected_at')->nullable();
            $table->dateTime('ready_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['status', 'received_at']);
            $table->index('customer_id');
        });

        Schema::create('battery_charging_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battery_charging_id')
                ->constrained('battery_chargings')
                ->cascadeOnDelete();
            $table->string('service_name');
            $table->decimal('qty', 10, 2)->default(1);
            $table->decimal('rate', 12, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('battery_charging_services');
        Schema::dropIfExists('battery_chargings');
    }
};
