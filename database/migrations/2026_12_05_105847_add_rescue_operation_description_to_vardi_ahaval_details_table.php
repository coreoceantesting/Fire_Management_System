<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vardi_ahaval_details', function (Blueprint $table) {
            $table->text('rescue_operation_description')->nullable()->after('woman_three');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vardi_ahaval_details', function (Blueprint $table) {
            $table->dropColumn('rescue_operation_description');
        });
    }
};
