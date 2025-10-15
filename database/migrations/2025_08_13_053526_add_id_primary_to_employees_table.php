<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            DB::statement('ALTER TABLE employees DROP PRIMARY KEY');
            DB::statement('ALTER TABLE employees ADD COLUMN id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST');
            DB::statement('ALTER TABLE employees ADD UNIQUE INDEX etf_no_unique (etf_no)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique('etf_no_unique');
            });
        DB::statement('ALTER TABLE employees DROP COLUMN id');

        DB::statement('ALTER TABLE employees ADD PRIMARY KEY (etf_no)');
        });
    }
};
