<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Ex: Certificado e-CNPJ Matriz
            $table->enum('type', ['A1', 'A3']);
            $table->date('expires_at');
            $table->string('password')->nullable(); // Guardar criptografado se necessário
            $table->string('file_path')->nullable(); // Para certificados A1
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
        Schema::dropIfExists('client_certificates');
    }
}
