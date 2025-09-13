<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // No doctrine/dbal needed when using raw SQL
        DB::statement("ALTER TABLE `discounts` MODIFY `type` VARCHAR(32) NOT NULL");
    }

    public function down(): void
    {
        // If you want to revert to enum (adjust as needed)
        DB::statement("ALTER TABLE `discounts`
            MODIFY `type` ENUM('fixed','percentage') NOT NULL");
    }
};
