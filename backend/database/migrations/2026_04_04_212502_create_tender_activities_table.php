<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tender_activities', function (Blueprint $row) {
            $row->id();
            $row->foreignId('tender_id')->constrained()->onDelete('cascade');
            $row->foreignId('user_id')->constrained()->onDelete('cascade');
            $row->string('action'); // e.g., 'status_change', 'winner_selected', 'document_uploaded'
            $row->text('description');
            $row->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tender_activities');
    }
};
