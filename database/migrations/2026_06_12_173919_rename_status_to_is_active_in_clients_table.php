<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add temp column
        Schema::table('clients', function (Blueprint $table) {
            $table->boolean('is_active_new')->default(true);
        });

        // 2. Sync data
        DB::table('clients')->where('status', 'inactive')->update(['is_active_new' => false]);

        // 3. Drop old, rename new
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->renameColumn('is_active_new', 'is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('status')->default('active');
        });

        DB::table('clients')->where('is_active', false)->update(['status' => 'inactive']);

        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
