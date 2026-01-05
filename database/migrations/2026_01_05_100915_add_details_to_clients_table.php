<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('email')->nullable()->after('name');
            $table->decimal('fee_value', 10, 2)->nullable()->after('notes'); // Valor do honorário
            $table->integer('due_day')->nullable()->after('fee_value'); // Dia do vencimento (1 a 31)
            $table->boolean('is_active')->default(true)->after('due_day'); // Status do cliente
        });
    }

    public function down()
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['email', 'fee_value', 'due_day', 'is_active']);
        });
    }
}
