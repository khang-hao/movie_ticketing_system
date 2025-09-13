<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            // add usage_limit if it doesn't exist
            if (!Schema::hasColumn('discounts', 'usage_limit')) {
                $table->unsignedInteger('usage_limit')->nullable()->after('minimum_purchase');
            }
            // add used_count
            if (!Schema::hasColumn('discounts', 'used_count')) {
                $table->unsignedInteger('used_count')->default(0)->after('usage_limit');
            }
        });

        // Optional: backfill from an old column name if you previously used 'redeemed_count'
        if (Schema::hasColumn('discounts', 'redeemed_count')) {
            DB::statement('UPDATE discounts SET used_count = COALESCE(redeemed_count, 0) WHERE used_count = 0');
        }
    }

    public function down(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            if (Schema::hasColumn('discounts', 'used_count')) {
                $table->dropColumn('used_count');
            }
            // don’t drop usage_limit in down() unless you’re sure
        });
    }
};
