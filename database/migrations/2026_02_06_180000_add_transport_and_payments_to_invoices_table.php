<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransportAndPaymentsToInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('freight_mode', 2)->nullable()->after('recipient_zip'); // 0-9
            $table->string('carrier_name')->nullable()->after('freight_mode');
            $table->string('carrier_document', 20)->nullable()->after('carrier_name');
            $table->string('carrier_ie', 20)->nullable()->after('carrier_document');
            $table->string('carrier_address')->nullable()->after('carrier_ie');
            $table->string('carrier_city')->nullable()->after('carrier_address');
            $table->char('carrier_state', 2)->nullable()->after('carrier_city');
            $table->string('carrier_plate', 10)->nullable()->after('carrier_state');
            $table->char('carrier_plate_uf', 2)->nullable()->after('carrier_plate');
            $table->string('carrier_rntc', 20)->nullable()->after('carrier_plate_uf');
            $table->integer('volume_qty')->nullable()->after('carrier_rntc');
            $table->string('volume_species', 20)->nullable()->after('volume_qty');
            $table->string('volume_brand', 30)->nullable()->after('volume_species');
            $table->string('volume_number', 30)->nullable()->after('volume_brand');
            $table->decimal('volume_weight', 12, 3)->nullable()->after('volume_number');
            $table->json('payments_json')->nullable()->after('volume_weight');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'freight_mode',
                'carrier_name',
                'carrier_document',
                'carrier_ie',
                'carrier_address',
                'carrier_city',
                'carrier_state',
                'carrier_plate',
                'carrier_plate_uf',
                'carrier_rntc',
                'volume_qty',
                'volume_species',
                'volume_brand',
                'volume_number',
                'volume_weight',
                'payments_json',
            ]);
        });
    }
}
