<?php

namespace App\Http\Controllers;

use App\Models\Instansi;
use App\Models\Program;
use App\Models\UjiKompetensi;

class LandingPageController extends Controller
{
    public function index()
    {
        $latestYear = UjiKompetensi::query()
            ->whereIn('status_uji', ['dibuka', 'berjalan'])
            ->whereNotNull('waktu_uji')
            ->selectRaw('MAX(YEAR(waktu_uji)) as latest_year')
            ->value('latest_year');

        $ujiKompetensis = UjiKompetensi::with('program')
            ->whereIn('status_uji', ['dibuka', 'berjalan'])
            ->when($latestYear, fn ($query) => $query->whereYear('waktu_uji', $latestYear))
            ->orderByDesc('waktu_uji')
            ->get();

        $programs = Program::all();

        $instansis = Instansi::all();

        return view('landing', compact('ujiKompetensis', 'programs', 'instansis'));
    }
}
