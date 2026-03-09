<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    private $reservas = [
        [
            'id' => 101,
            'cancha' => 'Tenis A',
            'fecha' => '2026-03-05',
            'hora' => '18:00',
            'cliente' => 'Luis'
        ]
    ];

    public function index()
    {
        return view('bookings.index', ['reservas' => $this->reservas]);
    }

    public function create()
    {
        return view('bookings.create');
    }

    public function show($id)
    {
        $reserva = null;

        foreach ($this->reservas as $r) {
            if ($r['id'] == $id) {
                $reserva = $r;
            }
        }

        return view('bookings.show', ['reserva' => $reserva]);
    }
}
