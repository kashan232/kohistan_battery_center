<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sales')) {
            Schema::table('sales', function (Blueprint $table) {
                if (!Schema::hasColumn('sales', 'walkin_name')) {
                    $table->string('walkin_name')->nullable();
                }
                if (!Schema::hasColumn('sales', 'walkin_phone')) {
                    $table->string('walkin_phone', 50)->nullable()->after('walkin_name');
                }
            });
        }

        if (Schema::hasTable('productbookings')) {
            Schema::table('productbookings', function (Blueprint $table) {
                if (!Schema::hasColumn('productbookings', 'walkin_name')) {
                    $table->string('walkin_name')->nullable();
                }
                if (!Schema::hasColumn('productbookings', 'walkin_phone')) {
                    $table->string('walkin_phone', 50)->nullable()->after('walkin_name');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sales')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->dropColumn(['walkin_name', 'walkin_phone']);
            });
        }

        if (Schema::hasTable('productbookings')) {
            Schema::table('productbookings', function (Blueprint $table) {
                $table->dropColumn(['walkin_name', 'walkin_phone']);
            });
        }
    }
};
