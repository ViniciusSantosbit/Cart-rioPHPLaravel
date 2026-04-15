<?php

namespace App\Http\Controllers;

use App\Models\Cartorio;
use App\Models\Municipio;
use Illuminate\Http\Request;

class CartorioController extends Controller
{
    // 1. LISTAR CARTÓRIOS
    public function index()
    {
        $cartorios = Cartorio::with('municipio.estado')->get();
        return view('cartorios.index', compact('cartorios'));
    }

    // 2. TELA DE CADASTRO
    public function create()
    {
        $municipios = Municipio::all();
        return view('cartorios.create', compact('municipios'));
    }

    // 3. SALVAR NO BANCO
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:150',
            'cnpj' => 'required|unique:cartorios,cnpj',
            'nome_tabeliao' => 'required',
            'municipio_id' => 'required|exists:municipios,id'
        ]);

        Cartorio::create($request->all());

        return redirect()->route('cartorios.index')->with('success', 'Cartório criado!');
    }

    // 4. TELA DE EDIÇÃO
    public function edit(Cartorio $cartorio)
    {
        $municipios = Municipio::all();
        return view('cartorios.edit', compact('cartorio', 'municipios'));
    }

    // 5. ATUALIZAR DADOS
    public function update(Request $request, Cartorio $cartorio)
    {
        $request->validate([
            'nome' => 'required|max:150',
            'cnpj' => 'required|unique:cartorios,cnpj,' . $cartorio->id,
            'nome_tabeliao' => 'required',
            'municipio_id' => 'required|exists:municipios,id'
        ]);

        $cartorio->update($request->all());

        return redirect()->route('cartorios.index')->with('success', 'Atualizado com sucesso!');
    }

    // 6. EXCLUIR (SOFT DELETE)
    public function destroy(Cartorio $cartorio)
    {
        $cartorio->delete();
        return redirect()->route('cartorios.index')->with('success', 'Removido para a lixeira!');
    }
}