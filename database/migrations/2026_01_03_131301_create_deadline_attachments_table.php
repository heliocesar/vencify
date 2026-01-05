<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeadlineAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deadline_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deadline_id')->constrained()->onDelete('cascade');
            $table->string('file_path');
            $table->string('original_name'); // Para o usuário ver "Guia_FGTS.pdf" e não um código aleatório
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
        Schema::dropIfExists('deadline_attachments');
    }
}
