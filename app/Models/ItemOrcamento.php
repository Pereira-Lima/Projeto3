<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemOrcamento extends Model
{
    protected $table = 'itens_orcamentos';

    protected $fillable = [
        'orcamento_id',
        'produto_id',
        'quantidade',
        'valor_unitario',
        'valor_total'
    ];

    public function orcamento()
    {
        return $this->belongsTo(Orcamento::class);
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}
