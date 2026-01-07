<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddViewedAtToClientCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('client_certificates', function (Blueprint $table) {
            // Registra quando o cliente clicou no link do e-mail
            $table->timestamp('last_alert_viewed_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('client_certificates', function (Blueprint $table) {
            $table->dropColumn('last_alert_viewed_at');
        });
    }
}
