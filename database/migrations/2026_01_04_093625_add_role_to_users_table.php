<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoleToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // 'super_admin': Você (cadastra escritórios)
            // 'admin': Dono do escritório (cadastra funcionários e clientes)
            // 'user': Funcionário (apenas opera o sistema)
            $table->string('role')->default('user')->after('office_id');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
}
