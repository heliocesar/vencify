<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNfeEmitterFieldsToClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('nfe_ie', 20)->nullable()->after('nfe_enabled');
            $table->string('nfe_crt', 3)->nullable()->after('nfe_ie'); // 1,2,3
            $table->string('nfe_regime', 60)->nullable()->after('nfe_crt');
            $table->string('nfe_address')->nullable()->after('nfe_regime');
            $table->string('nfe_number', 20)->nullable()->after('nfe_address');
            $table->string('nfe_neighborhood')->nullable()->after('nfe_number');
            $table->string('nfe_city')->nullable()->after('nfe_neighborhood');
            $table->string('nfe_city_code', 20)->nullable()->after('nfe_city');
            $table->string('nfe_zip', 10)->nullable()->after('nfe_city_code');
            $table->string('nfe_phone', 20)->nullable()->after('nfe_zip');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'nfe_ie',
                'nfe_crt',
                'nfe_regime',
                'nfe_address',
                'nfe_number',
                'nfe_neighborhood',
                'nfe_city',
                'nfe_city_code',
                'nfe_zip',
                'nfe_phone',
            ]);
        });
    }
}
