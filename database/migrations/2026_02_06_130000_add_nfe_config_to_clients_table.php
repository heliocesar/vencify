<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNfeConfigToClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->char('nfe_uf', 2)->nullable()->after('notes');
            $table->string('nfe_environment', 20)->nullable()->after('nfe_uf'); // homologacao | producao
            $table->string('nfe_provider', 80)->nullable()->after('nfe_environment');
            $table->string('nfe_series', 10)->nullable()->after('nfe_provider');
            $table->unsignedInteger('nfe_next_number')->nullable()->after('nfe_series');
            $table->boolean('nfe_enabled')->default(false)->after('nfe_next_number');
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
                'nfe_uf',
                'nfe_environment',
                'nfe_provider',
                'nfe_series',
                'nfe_next_number',
                'nfe_enabled',
            ]);
        });
    }
}
