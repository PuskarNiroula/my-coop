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
        Schema::create('stock_batches', function (Blueprint $table) {
            $table->id('stock_batch_id');

            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('purchase_item_id');

            $table->decimal('quantity', 15, 3);
            $table->decimal('remaining_quantity', 15, 3);
            $table->decimal('rate', 15, 4)->nullable();
            $table->timestamps();

            $table->foreign('product_id')
                ->references('product_id')
                ->on('products')
                ->restrictOnDelete();

            $table->foreign('purchase_item_id')
                ->references('purchase_item_id')
                ->on('purchase_items')
                ->restrictOnDelete();

            $table->index(['product_id', 'created_at']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_batches');
    }
};
