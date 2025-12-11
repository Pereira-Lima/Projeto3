<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContasReceberController extends Controller
{
    public function index()
    {
        return view('vendas.contas_receber');
    }

    public function create()
    {
        return view('vendas.contas_receber_create');
    }

    public function store(Request $request)
    {
        return redirect()->route('contas.receber.index')->with('success', 'Conta a receber registrada!');
    }

    public function show($id)
    {
        return view('vendas.contas_receber_show', compact('id'));
    }

    public function edit($id)
    {
        return view('vendas.contas_receber_edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('contas.receber.index')->with('success', 'Conta a receber atualizada!');
    }

    public function destroy($id)
    {
        return redirect()->route('contas.receber.index')->with('success', 'Conta removida!');
    }
}

