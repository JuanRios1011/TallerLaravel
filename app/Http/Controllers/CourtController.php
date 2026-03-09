<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourtController extends Controller
{
    private $canchas = [
        ['id' => 1, 'nombre' => 'Tenis A', 'tipo' => 'Tenis', 'precioHora' => 25000],
        ['id' => 2, 'nombre' => 'Fútbol 5', 'tipo' => 'Fútbol', 'precioHora' => 90000],
        ['id' => 3, 'nombre' => 'Tenis B', 'tipo' => 'Tenis', 'precioHora' => 22000]
    ];

    public function index()
    {
        return view('courts.index', ['canchas' => $this->canchas]);
    }

    public function create()
    {
        return view('courts.create');
    }

    public function show($id)
    {
        $cancha = null;

        foreach ($this->canchas as $c) {
            if ($c['id'] == $id) {
                $cancha = $c;
            }
        }

        return view('courts.show', ['cancha' => $cancha]);
    }
}
