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
        Schema::create('tenders', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->json('specifications')->nullable();
            $table->enum('status', ['draft', 'open', 'aanwijzing', 'bidding', 'closed', 'finished'])->default('draft');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->dateTime('aanwijzing_start')->nullable();
            $table->dateTime('aanwijzing_end')->nullable();
            $table->dateTime('bidding_start');
            $table->dateTime('bidding_end');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenders');
    }
};
