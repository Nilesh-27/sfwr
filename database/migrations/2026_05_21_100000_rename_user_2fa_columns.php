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
        Schema::table('user_2fa', function (Blueprint $table) {
            $table->renameColumn('user_id', 'user_id_sfwr');
            $table->renameColumn('secret_base32', 'secret_base32_sfwr');
            $table->renameColumn('enabled', 'enabled_sfwr');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_2fa', function (Blueprint $table) {
            $table->renameColumn('user_id_sfwr', 'user_id');
            $table->renameColumn('secret_base32_sfwr', 'secret_base32');
            $table->renameColumn('enabled_sfwr', 'enabled');
        });
    }
};
