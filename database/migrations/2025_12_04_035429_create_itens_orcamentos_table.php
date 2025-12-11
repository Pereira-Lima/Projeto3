<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('orcamento_itens', function (Blueprint $table) {
        $table->id();

        $table->foreignId('orcamento_id')
            ->constrained('orcamentos')
            ->onDelete('cascade');

        $table->foreignId('produto_id')
            ->constrained('produtos')
            ->onDelete('cascade');

        $table->integer('quantidade');
        $table->decimal('valor_unitario', 10, 2);
        $table->decimal('valor_total', 10, 2);

        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('itens_orcamentos');
    }
};
