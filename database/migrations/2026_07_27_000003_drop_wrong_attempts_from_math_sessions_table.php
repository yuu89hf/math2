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
        if (Schema::hasColumn('math_sessions', 'wrong_attempts')) {
            Schema::table('math_sessions', function (Blueprint $table) {
                $table->dropColumn('wrong_attempts');
            });
        }
    }

    public function down(): void
    {
        //
    }
};
