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

        Schema::create('purchases', function (Blueprint $table) {
            $table->id('purchase_id');

            $table->unsignedBigInteger('supplier_id');

            $table->string('invoice_number', 100)->unique();
            $table->string('supplier_invoice_number', 100)->nullable();

            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('amount_after_discount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);

            $table->unsignedBigInteger('payment_method_id')->nullable();

            $table->string('status', 30)->default('active');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('day_book_id');
            $table->unsignedBigInteger('fiscal_year_id');
            $table->unsignedBigInteger('year_id');

            $table->timestamps();


            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers');
            $table->foreign('day_book_id')->references('day_book_id')->on('day_books');
            $table->foreign('fiscal_year_id')->references('fiscal_year_id')->on('fiscal_years');
            $table->foreign('year_id')->references('year_id')->on('years');
            $table->foreign('payment_method_id')->references('payment_method_id')->on('payment_methods');
            $table->foreign('created_by')->references('id')->on('users');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase');
    }
};
