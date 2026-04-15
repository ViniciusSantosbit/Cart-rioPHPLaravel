<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cartorios', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);
            $table->char('cnpj', 18)->unique();
            $table->string('nome_tabeliao', 150);
            $table->boolean('ativo')->default(true);
            $table->foreignId('municipio_id')->constrained('municipios');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['municipio_id', 'ativo']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('cartorios');
    }
};