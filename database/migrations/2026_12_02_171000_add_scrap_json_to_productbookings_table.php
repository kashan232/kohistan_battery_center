<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productbookings', function (Blueprint $table) {
            $table->longText('scrap_json')->nullable()->after('user_group_ids');
        });
    }

    public function down(): void
    {
        Schema::table('productbookings', function (Blueprint $table) {
            $table->dropColumn('scrap_json');
        });
    }
};
