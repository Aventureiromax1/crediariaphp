<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AterroController extends Controller
{
    public function index()
    {
        return view('view_tonelagem');
    }

    public function calculosCaminhao(Request $request)
    {
        $request->validate([
            'pesoBruto' => ['required', 'numeric', 'min:0'],
            'tara' => ['required', 'numeric', 'min:0'],
            'valorTonelada' => ['required', 'numeric', 'min:0'],
        ]);

        $pesoBruto = (float) $request->input('pesoBruto');
        $tara = (float) $request->input('tara');
        $valorTonelada = (float) $request->input('valorTonelada');

        $pesoLiquido = max(0, $pesoBruto - $tara);
        $totalLiquido = $pesoLiquido * $valorTonelada;

        return view('view_calculos', [
            'pesoLiquido' => $pesoLiquido,
            'totalLiquido' => $totalLiquido,
        ]);
    }
}
