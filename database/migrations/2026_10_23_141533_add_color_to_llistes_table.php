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
        if (! Schema::hasColumn('llistes', 'color')) {
            Schema::table('llistes', function (Blueprint $table) {
                $table->string('color', 7)->nullable()->default(null);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('llistes', 'color')) {
            Schema::table('llistes', function (Blueprint $table) {
                $table->dropColumn('color');
            });
        }
    }
};
