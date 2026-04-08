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
        Schema::table('activity_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('activity_logs', 'details') && Schema::hasColumn('activity_logs', 'description')) {
                // keep old column by copying description to details for compatibility
                $table->text('details')->nullable()->after('action');
            } elseif (!Schema::hasColumn('activity_logs', 'details')) {
                $table->text('details')->nullable()->after('action');
            }

            if (!Schema::hasColumn('activity_logs', 'color_class')) {
                $table->string('color_class')->nullable()->after('details');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            if (Schema::hasColumn('activity_logs', 'color_class')) {
                $table->dropColumn('color_class');
            }
            if (Schema::hasColumn('activity_logs', 'details')) {
                $table->dropColumn('details');
            }
        });
    }
};
