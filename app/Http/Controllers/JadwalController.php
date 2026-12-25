<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class JadwalController extends Controller
{
    private const INFOJADWAL = 'https://infolab-ung.github.io/infojadwal';

    public function index(): View
    {
        return view('jadwal.index', ['urlInfojadwal' => self::INFOJADWAL]);
    }
}
