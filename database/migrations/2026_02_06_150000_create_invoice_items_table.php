<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->string('description');
            $table->string('ncm', 8)->nullable();
            $table->string('cfop', 4)->nullable();
            $table->string('cst', 3)->nullable();
            $table->string('ucom', 6)->default('UN');
            $table->decimal('quantity', 12, 4);
            $table->decimal('unit_value', 12, 4);
            $table->decimal('total_value', 12, 2);
            $table->decimal('vbc', 12, 2)->nullable();
            $table->decimal('picms', 8, 4)->nullable();
            $table->decimal('vicms', 12, 2)->nullable();
            $table->decimal('ppis', 8, 4)->nullable();
            $table->decimal('vpis', 12, 2)->nullable();
            $table->decimal('pcofins', 8, 4)->nullable();
            $table->decimal('vcofins', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoice_items');
    }
}
