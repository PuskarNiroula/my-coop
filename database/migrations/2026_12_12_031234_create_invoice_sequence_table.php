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
        Schema::create('invoice_sequence', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_type', 50);
            $table->string('prefix', 20);
            $table->unsignedBigInteger('next_sequence')->default(1);
            $table->unsignedBigInteger('fiscal_year_id');
            $table->timestamps();

            $table->foreign('fiscal_year_id')
                ->references('fiscal_year_id')
                ->on('fiscal_years')
                ->restrictOnDelete();

            $table->unique(
                ['voucher_type', 'fiscal_year_id'],
                'invoice_sequence_type_year_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_sequence');
    }
};
