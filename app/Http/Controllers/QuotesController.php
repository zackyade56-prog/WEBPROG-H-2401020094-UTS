<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class QuotesController extends Controller
{
public function index()
{
    $path = storage_path('app/quotes.json');

    if (!file_exists($path)) {
        return "FILE quotes.json TIDAK DITEMUKAN";
    }

    $quotes = json_decode(file_get_contents($path), true);

    if (!is_array($quotes)) {
        return "FORMAT JSON SALAH / TIDAK BISA DIBACA";
    }

    return view('quotes', compact('quotes'));

}

}

