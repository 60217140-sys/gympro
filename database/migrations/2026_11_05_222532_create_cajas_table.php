<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->foreignId('user_id')->constrained('users');
            $table->decimal('monto_apertura', 8, 2)->default(0);
            $table->decimal('total_sistema', 8, 2)->default(0);
            $table->decimal('monto_cierre', 8, 2)->nullable();
            $table->decimal('diferencia', 8, 2)->nullable();
            $table->string('estado')->default('cerrada'); // 'abierta' o 'cerrada'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cajas');
    }
};