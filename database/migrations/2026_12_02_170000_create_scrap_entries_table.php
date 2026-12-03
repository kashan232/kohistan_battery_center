<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scrap_entries', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_no', 30)->unique();
            $table->string('entry_type', 20)->default('purchase'); // purchase | sale_tradein | sale
            $table->unsignedBigInteger('sale_id')->nullable();
            $table->string('sale_invoice_no', 60)->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('party_name');
            $table->string('party_phone', 40)->nullable();
            $table->date('entry_date');
            $table->decimal('total_qty', 10, 2)->default(0);
            $table->decimal('total_weight_kg', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['entry_type', 'entry_date']);
            $table->index('sale_id');
        });

        Schema::create('scrap_entry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scrap_entry_id')
                ->constrained('scrap_entries')
                ->cascadeOnDelete();
            $table->string('battery_name');
            $table->string('calc_by', 10)->default('kg'); // kg | piece
            $table->decimal('qty', 10, 2)->default(1);
            $table->decimal('weight_kg', 12, 2)->default(0);
            $table->decimal('rate', 12, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scrap_entry_items');
        Schema::dropIfExists('scrap_entries');
    }
};
