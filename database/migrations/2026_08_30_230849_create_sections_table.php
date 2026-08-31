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
        Schema::create('sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assessment_form_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('code');
            $table->unsignedSmallInteger('position');

            $table->timestamps();

            $table->unique([
                'assessment_form_id',
                'code',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
