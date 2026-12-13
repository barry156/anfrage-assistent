<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('briefs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anfrage_id')->unique()->constrained('anfragen')->cascadeOnDelete();
            $table->text('summary');
            $table->json('goals');
            $table->json('features');
            $table->json('open_questions');
            $table->json('risks');
            $table->unsignedSmallInteger('effort_min_days');
            $table->unsignedSmallInteger('effort_max_days');
            $table->string('generator', 60);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('briefs');
    }
};
