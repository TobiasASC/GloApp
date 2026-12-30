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
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('term_en', 150);
            $table->string('translation_es', 150);
            $table->string('phonetic', 100)->nullable();
            $table->string('cefr_level', 5)->nullable();
            $table->char('country_code', 2)->nullable();
            $table->string('accent_code', 10)->default('en-US');
            $table->text('example_en')->nullable();
            $table->text('example_es')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('category_id');
            $table->index('cefr_level');
            $table->index('country_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};
