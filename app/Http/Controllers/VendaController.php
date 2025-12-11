<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VendaController extends Controller
{
    public function index()
    {
        return view('vendas.vendas');
    }

    public function create()
    {
        return view('vendas.vendas_create');
    }

    public function store(Request $request)
    {
        return redirect()->route('vendas.index')->with('success', 'Venda registrada com sucesso!');
    }

    public function show($id)
    {
        return view('vendas.vendas_show', compact('id'));
    }

    public function edit($id)
    {
        return view('vendas.vendas_edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('vendas.index')->with('success', 'Venda atualizada!');
    }

    public function destroy($id)
    {
        return redirect()->route('vendas.index')->with('success', 'Venda removida!');
    }
}

