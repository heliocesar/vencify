<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFilePathToDeadlinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('deadlines', function (Blueprint $table) {
            // Armazenamos o caminho do arquivo. Nullable pois nem todo vencimento terá guia.
            $table->string('file_path')->nullable()->after('notes');
        });
    }

    public function down()
    {
        Schema::table('deadlines', function (Blueprint $table) {
            $table->dropColumn('file_path');
        });
    }
}
