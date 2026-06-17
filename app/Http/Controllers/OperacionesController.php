<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\add;
use App\Models\Subtract;
use App\Models\Circle;
use App\Models\Quadratic;
use App\Models\Triangle;
use App\Models\Factorial;
use App\Models\Prime;
use App\Models\Friend;

class OperacionesController extends Controller
{


    //Sumar
    public function sumar(Request $request)
    {
        $numero1 = $request->numero1;
        $numero2 = $request->numero2;

        $resultado = $numero1 + $numero2;

        Add::create([
            'num1' => $numero1,
            'num2' => $numero2,
            'resul' => $resultado
        ]);

        return $resultado;
    }

    //Restar
    public function frm_restar()
    {
        return view('frm_restar');
    }

    public function restar(Request $request)
    {
        $numero1 = $request->numero1;
        $numero2 = $request->numero2;

        $resultado = $numero1 - $numero2;

        Subtract::create([
            'num1' => $numero1,
            'num2' => $numero2,
            'result' => $resultado
        ]);

        return $resultado;
    }

    //Cuadratica
    public function frm_cuadratica()
    {
        return view('frm_cuadratica');
    }
    public function cuadratica(Request $request)
    {
        $a = $request->a;
        $b = $request->b;
        $c = $request->c;

        $discriminante = ($b * $b) - (4 * $a * $c);

        if ($discriminante < 0) {
            return "La ecuación no tiene soluciones reales";
        }

        $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
        $x2 = (-$b - sqrt($discriminante)) / (2 * $a);

        Quadratic::create([
            'a' => $a,
            'b' => $b,
            'c' => $c,
            'x1' => $x1,
            'x2' => $x2
        ]);

        return "X1 = " . $x1 . " | X2 = " . $x2;
    }

    //Area de un triangulo
    public function frm_triangulo()
    {
        return view('frm_triangulo');
    }
    public function triangulo(Request $request)
    {
        $base = $request->base;
        $altura = $request->altura;

        $resultado = ($base * $altura) / 2;

        Triangle::create([
            'base' => $base,
            'altura' => $altura,
            'result' => $resultado
        ]);

        return $resultado;
    }

    //Area de un circulo
    public function frm_circulo()
    {
        return view('frm_circulo');
    }
    public function circulo(Request $request)
    {
        $radio = $request->radio;

        $resultado = pi() * ($radio * $radio);

        Circle::create([
            'radio' => $radio,
            'result' => $resultado
        ]);

        return $resultado;
    }

    //factorial
    public function frm_factorial()
    {
        return view('frm_factorial');
    }

    public function factorial(Request $request)
    {
        $numero = $request->numero;

        $resultado = 1;

        for ($i = 1; $i <= $numero; $i++) {
            $resultado *= $i;
        }

        Factorial::create([
            'numero' => $numero,
            'resultado' => $resultado
        ]);

        return $resultado;
    }

    //Numero Primo
    public function frm_primo()
    {
        return view('frm_primo');
    }

    public function primo(Request $request)
    {
        $numero = $request->numero;

        $esPrimo = true;

        if ($numero <= 1) {
            $esPrimo = false;
        } else {
            for ($i = 2; $i < $numero; $i++) {
                if ($numero % $i == 0) {
                    $esPrimo = false;
                    break;
                }
            }
        }

        $resultado = $esPrimo ? "Es primo" : "No es primo";

        Prime::create([
            'numero' => $numero,
            'resultado' => $resultado
        ]);

        return $resultado;
    }

    //amigos
    public function frm_amigos()
    {
        return view('frm_amigos');
    }
    public function amigos(Request $request)
    {
        $numero1 = $request->numero1;
        $numero2 = $request->numero2;

        $suma1 = 0;
        $suma2 = 0;

        for ($i = 1; $i < $numero1; $i++) {
            if ($numero1 % $i == 0) {
                $suma1 += $i;
            }
        }

        for ($i = 1; $i < $numero2; $i++) {
            if ($numero2 % $i == 0) {
                $suma2 += $i;
            }
        }

        if ($suma1 == $numero2 && $suma2 == $numero1) {
            $resultado = "Son amigos";
        } else {
            $resultado = "No son amigos";
        }

        Friend::create([
            'numero1' => $numero1,
            'numero2' => $numero2,
            'resultado' => $resultado
        ]);

        return $resultado;
    }
}