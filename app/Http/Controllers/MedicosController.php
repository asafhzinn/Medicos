<?php

namespace App\Http\Controllers;

use App\Models\Medicos;
use Illuminate\Http\Request;

class MedicosController extends Controller
{
   public function store(Request $request)
    {
		$medico = Medicos::create([
        'nome_completo' => $request->nome_completo,
        'especialidade' => $request->especialidade,
        'crm' => $request->crm,
        'data_nascimento' => $request->data_nascimento,
        'cpf' => $request->cpf,
        'email' => $request->email,
        'telefone' => $request->telefone,
        'horario' => $request->horario
    ]);   
        return response()->json($medico);
    }
}
