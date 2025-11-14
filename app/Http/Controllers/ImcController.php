<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FaixasModel;
use App\Models\ImcModel;

class ImcController extends Controller
{
    public function index()
    {

        $resultado = [
            "imc" => "",
            "faixa" => ""
        ];
        return view('imc.index')->with('resultado', $resultado);
    }



    public function store(Request $request)

    {
        $data = $request->all();
        $peso = $data['peso'];
        $altura = $data['altura'];
        $nome = $data['nome'];

        $resultado = $this->calcularImc($peso, $altura);
        $resultado['nome'] = $nome;

        $idFaixa = FaixasModel::where('categoria', $resultado['faixa'])->value('idFaixa');

        $imcModel = new ImcModel();

        $imcModel->nome = $nome;
        $imcModel->altura = $altura;
        $imcModel->peso = $peso;
        $imcModel->idFaixa = $idFaixa;
        $imcModel->idusers = 1;

        $imcModel->save();

        
     return view('imc.index')->with('resultado', $resultado);

    }
    private function calcularImc($peso, $altura)

    { 
        $imc = $peso / ($altura **2);
        $resultado ['imc'] = round ($imc, 2);
        switch (true) {
            case ($imc < 18.5):
                $resultado ['faixa'] = 'Abaixo do peso';
                break;
                case ($imc >= 18.5 && $imc < 25):
                    $resultado['faixa'] = 'Peso normal';
                    break;
                    case ($imc >= 25 && $imc < 30):
                        $resultado['faixa'] = 'Sobrepeso';
                        case ($imc >= 30 && $imc < 35):
                            $resultado['faixa'] = 'Obesidade grau I';
                            break;
                            case ($imc >= 35 && $imc <40):
                                $resultado['faixa'] = 'Obesidade grau II';
                                break;
                                default:
                                $resultado['faixa'] = 'Obesidade grau III';
                                break; 
        }
        return $resultado;
    }
}
