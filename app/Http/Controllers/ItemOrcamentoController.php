<?php

namespace App\Http\Controllers;

use App\Models\ItemOrcamento;
use App\Models\Orcamento;
use App\Models\Produto;
use Illuminate\Http\Request;

class ItemOrcamentoController extends Controller
{
    public function create($orcamento_id)
    {
        $orcamento = Orcamento::findOrFail($orcamento_id);
        $produtos = Produto::all();

        return view('orcamentos.itens.create', compact('orcamento', 'produtos'));
    }

    public function store(Request $request, $orcamento_id)
    {
        $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'quantidade' => 'required|integer|min:1',
        ]);

        $produto = Produto::findOrFail($request->produto_id);

        ItemOrcamento::create([
            'orcamento_id' => $orcamento_id,
            'produto_id' => $produto->id,
            'quantidade' => $request->quantidade,
            'valor_unitario' => $produto->valor ?? 0,
            'valor_total' => ($produto->valor ?? 0) * $request->quantidade,
        ]);

        return redirect()->route('orcamentos.show', $orcamento_id)
            ->with('success', 'Item adicionado ao orçamento!');
    }

    public function destroy($id)
    {
        $item = ItemOrcamento::findOrFail($id);
        $orcamento_id = $item->orcamento_id;

        $item->delete();

        return redirect()->route('orcamentos.show', $orcamento_id)
            ->with('success', 'Item removido!');
    }
}
