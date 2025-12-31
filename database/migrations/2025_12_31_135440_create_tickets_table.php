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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->integer('numero');

            $table->foreignId('tipo_id')->constrained('tipos_ticket');
            $table->foreignId('area_id')->constrained('areas');

            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('ubicacion_id')->nullable()->constrained('ubicaciones');

            $table->tinyIncrements('estado')->default(0);

            $table->timestamp('solicitado_en')->useCurrent();
            $table->timestamp('atendido_en')->nullable();
            $table->timestamp('finalizado_en')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
