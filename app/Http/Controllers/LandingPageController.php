<?php

namespace App\Http\Controllers;

use App\Models\Instansi;
use App\Models\Program;
use App\Models\UjiKompetensi;

class LandingPageController extends Controller
{
    public function index()
    {
        $ujiKompetensis = UjiKompetensi::with('program')
            ->whereIn('status_uji', ['dibuka', 'berjalan'])
            ->orderBy('waktu_uji')
            ->get();

        $programs = Program::all();

        $instansis = Instansi::all();

        return view('landing', compact('ujiKompetensis', 'programs', 'instansis'));
    }
}
