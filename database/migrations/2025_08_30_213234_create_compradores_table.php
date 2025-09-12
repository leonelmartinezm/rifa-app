<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compradores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('raffle_number_id');
            $table->string('nombre');
            $table->string('apellido');
            $table->string('telefono');
            $table->string('comprobante')->nullable();
            $table->string('referencia')->nullable();
            $table->timestamps();

            $table->foreign('raffle_number_id')->references('id')->on('raffle_numbers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('compradores');
    }
};