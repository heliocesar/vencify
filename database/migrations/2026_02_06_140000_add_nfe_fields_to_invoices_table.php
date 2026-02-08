<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNfeFieldsToInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->char('nfe_uf', 2)->nullable()->after('notes');
            $table->string('nfe_environment', 20)->nullable()->after('nfe_uf');
            $table->string('nfe_protocol', 40)->nullable()->after('nfe_environment');
            $table->text('nfe_last_error')->nullable()->after('nfe_protocol');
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
            $table->dropColumn(['nfe_uf', 'nfe_environment', 'nfe_protocol', 'nfe_last_error']);
        });
    }
}
