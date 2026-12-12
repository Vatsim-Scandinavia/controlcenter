<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rating_training', function (Blueprint $table) {
            $table->timestamp('partially_completed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rating_training', function (Blueprint $table) {
            $table->dropColumn('partially_completed_at');
        });
    }
};
