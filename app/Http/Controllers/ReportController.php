<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function monthly(?string $mes = null)
    {
        if (!$mes) {
            return view('reports.monthly', ['mes' => null]);
        }

        $resumen = [
            'totalReservas' => 10,
            'totalIngresos' => 250000
        ];

        return view('reports.monthly', [
            'mes' => $mes,
            'resumen' => $resumen
        ]);
    }
}