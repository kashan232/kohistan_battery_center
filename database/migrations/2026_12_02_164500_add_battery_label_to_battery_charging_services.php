<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('battery_charging_services', function (Blueprint $table) {
            $table->string('battery_label')->nullable()->after('battery_charging_id');
        });
    }

    public function down(): void
    {
        Schema::table('battery_charging_services', function (Blueprint $table) {
            $table->dropColumn('battery_label');
        });
    }
};
