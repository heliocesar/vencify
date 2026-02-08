<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRecipientFieldsToInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('recipient_name')->nullable()->after('notes');
            $table->string('recipient_document', 20)->nullable()->after('recipient_name');
            $table->string('recipient_ie', 20)->nullable()->after('recipient_document');
            $table->string('recipient_email')->nullable()->after('recipient_ie');
            $table->string('recipient_phone', 20)->nullable()->after('recipient_email');
            $table->string('recipient_address')->nullable()->after('recipient_phone');
            $table->string('recipient_number', 20)->nullable()->after('recipient_address');
            $table->string('recipient_neighborhood')->nullable()->after('recipient_number');
            $table->string('recipient_city')->nullable()->after('recipient_neighborhood');
            $table->string('recipient_city_code', 20)->nullable()->after('recipient_city');
            $table->char('recipient_state', 2)->nullable()->after('recipient_city_code');
            $table->string('recipient_zip', 10)->nullable()->after('recipient_state');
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
                'recipient_name',
                'recipient_document',
                'recipient_ie',
                'recipient_email',
                'recipient_phone',
                'recipient_address',
                'recipient_number',
                'recipient_neighborhood',
                'recipient_city',
                'recipient_city_code',
                'recipient_state',
                'recipient_zip',
            ]);
        });
    }
}
