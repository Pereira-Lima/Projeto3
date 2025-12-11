<?php

namespace App\Http\Controllers;

use App\Models\Orcamento;
use App\Models\Cliente;
use Illuminate\Http\Request;

class OrcamentoController extends Controller
{
    public function index()
    {
        $orcamentos = Orcamento::with('cliente')->paginate(10);
        return view('orcamentos.index', compact('orcamentos'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        return view('orcamentos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
        ]);

        $orcamento = Orcamento::create([
            'cliente_id' => $request->cliente_id,
            'data_orcamento' => now(),
            'valor_total' => 0,
            'status' => 'Aberto'
        ]);

        return redirect()->route('orcamentos.index')->with('success', 'Orçamento criado com sucesso!');
    }

    public function show(Orcamento $orcamento)
    {
        return view('orcamentos.show', compact('orcamento'));
    }

    public function edit(Orcamento $orcamento)
    {
        $clientes = Cliente::all();
        return view('orcamentos.edit', compact('orcamento', 'clientes'));
    }

    public function update(Request $request, Orcamento $orcamento)
    {
        $orcamento->update($request->all());

        return redirect()->route('orcamentos.index')->with('success', 'Orçamento atualizado!');
    }

    public function destroy(Orcamento $orcamento)
    {
        $orcamento->delete();
        return redirect()->route('orcamentos.index')->with('success', 'Orçamento removido!');
    }
}
