<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('battery_charging_batteries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battery_charging_id')
                ->constrained('battery_chargings')
                ->cascadeOnDelete();
            $table->string('battery_name');
            $table->unsignedInteger('qty')->default(1);
            $table->string('serial_no', 100)->nullable();
            $table->string('condition_notes')->nullable();
            $table->decimal('rate', 12, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('battery_charging_batteries');
    }
};
