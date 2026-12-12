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

        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id('purchase_item_id');

            $table->unsignedBigInteger('purchase_id');
            $table->unsignedBigInteger('product_id');

            $table->decimal('quantity', 15, 3);
            $table->decimal('rate', 15, 2);
            $table->unsignedBigInteger('unit_id');

            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);

            $table->foreign('purchase_id')
                ->references('purchase_id')
                ->on('purchases')
                ->cascadeOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
