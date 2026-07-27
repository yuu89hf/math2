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
        Schema::create('math_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('session_id')->nullable()->index();
            $table->integer('dividend');
            $table->integer('divisor');
            $table->integer('quotient');
            $table->enum('mode', ['interactive', 'auto'])->default('interactive');
            $table->integer('total_steps')->default(1);
            $table->integer('hints_used')->default(0);
            $table->integer('duration_seconds')->default(0);
            $table->timestamp('completed_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('math_sessions');
    }
};
