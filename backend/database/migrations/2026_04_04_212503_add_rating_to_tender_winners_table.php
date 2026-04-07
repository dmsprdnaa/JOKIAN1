<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tender_winners', function (Blueprint $table) {
            $table->integer('rating')->nullable(); // 1-5 stars
            $table->text('review')->nullable(); // Internal admin review
        });
    }

    public function down(): void
    {
        Schema::table('tender_winners', function (Blueprint $table) {
            $table->dropColumn(['rating', 'review']);
        });
    }
};
