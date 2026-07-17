<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->id('idempleados');
            $table->unsignedBigInteger('idciudades');
            $table->unsignedBigInteger('iddepartamentos');

            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('direccion',100)->nullable();
            $table->string('email',100);
            $table->string('estado',100);
            $table->date('fecha_ingreso');
            $table->date('fecha_retiro')->nullable();
            $table->decimal('sueldo',12,0);

            $table->timestamps();

            $table->foreign('idciudades')->references('idciudades')->on('ciudades');
            $table->foreign('iddepartamentos')->references('iddepartamentos')->on('departamentos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
