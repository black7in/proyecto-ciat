<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\TipoMuestra;
use App\Enums\EstadoMuestra;
use App\Enums\TipoSemilla;
use App\Enums\ParteVegetal;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('muestras', function (Blueprint $table) {
            $table->id();

            // Cliente que entrega la muestra
            $table->foreignId('cliente_id')->constrained()->cascadeOnDelete();

            // Código visible único
            $table->string('codigo')->unique();

            // Fechas
            $table->date('fecha_muestreo')->nullable();
            $table->date('fecha_recepcion');

            $table->enum('tipo', array_column(TipoMuestra::cases(), 'value'))->index();
            $table->enum('estado', array_column(EstadoMuestra::cases(), 'value'))
                ->default(EstadoMuestra::RECIBIDA->value) // ajusta al caso correcto
                ->index();

            $table->decimal('cantidad', 10, 2)->nullable();
            //$table->string('cantidad')->nullable();

            // Unidad (catálogo) - ¡OJO a la tabla correcta!
            $table->foreignId('unidad_id')->nullable()->constrained('unidades')->nullOnDelete();

            $table->text('observaciones')->nullable();

            // ---- Subtipo: SEMILLA ----
            $table->enum('tamano_semilla', array_column(TipoSemilla::cases(), 'value'))->nullable();
            $table->foreignId('semilla_id')->nullable()->constrained('semillas')->nullOnDelete();

            // ---- Subtipo: VEGETAL ----
            $table->enum('parte_vegetal', array_column(ParteVegetal::cases(), 'value'))->nullable();
            $table->foreignId('vegetal_id')->nullable()->constrained('vegetales')->nullOnDelete();

            // ---- Subtipo: INSECTO ----
            $table->foreignId('insecto_id')->nullable()->constrained('insectos')->nullOnDelete();

            // ---- Subtipo: ÁCARO ----
            $table->foreignId('acaro_id')->nullable()->constrained('acaros')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('muestras');
    }
};
