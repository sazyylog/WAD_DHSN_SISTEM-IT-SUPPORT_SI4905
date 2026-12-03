<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    public function index()
    {
        $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
        $json = $response->json();

        $provinsi = $json ?? [];

        return view('wilayah.index', compact('provinsi'));
    }
}