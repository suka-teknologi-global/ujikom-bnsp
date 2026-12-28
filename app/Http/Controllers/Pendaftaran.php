<?php

namespace App\Http\Controllers;

use App\Events\SiswaMendaftarUjikom;
use App\Http\Requests\PendaftaranRequest;
use App\Jobs\TestJob;
use App\Models\DetailUser;
use App\Models\ListSiswaUjikom;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class Pendaftaran extends Controller
{
    public function index()
    {
        $ujiKompetensis = \App\Models\UjiKompetensi::with(['program', 'instansi'])
            ->orderByDesc('waktu_uji')
            ->get();
        $instansis = \App\Models\Instansi::all();
        // Run TestJob
        TestJob::dispatch();
        return view('pendaftaran.index', compact('ujiKompetensis', 'instansis'));
    }
    public function store(PendaftaranRequest $request)
    {
        if (Auth::check()) {
            abort_unless(Auth::user()->hasRole('peserta'), 403);

            $validated = $request->validated();
            $alreadyRegistered = ListSiswaUjikom::query()
                ->where('user_id', Auth::id())
                ->where('uji_kompetensi_id', $validated['uji_kompetensi_id'])
                ->exists();

            if ($alreadyRegistered) {
                return back()->withInput()->with('error', 'Anda sudah terdaftar pada Uji Kompetensi ini.');
            }

            $this->daftarUjikompetensi(Auth::id(), $validated['uji_kompetensi_id']);

            return redirect('/dashboard-ujikom')->with('success', 'Pendaftaran Uji Kompetensi berhasil!');
        }

        try {
            DB::beginTransaction();

            $validated = $request->validated();

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'has_email_authentication' => 1,
            ]);

            $this->createDetailUser($user->id, $validated);
            $this->daftarUjikompetensi($user->id, $validated['uji_kompetensi_id']);
            $user->assignRole(Role::findByName('peserta', 'web'));
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Pendaftaran gagal: ' . $e->getMessage());
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard-ujikom')->with('success', 'Pendaftaran berhasil!');
    }

    private function createDetailUser($userId, $validated)
    {
        try {
            DetailUser::create([
                'user_id' => $userId,
                'nisn' => $validated['nisn'] ?? null,
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'agama' => $validated['agama'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'golongan_darah' => $validated['golongan_darah'] ?? null,
            ]);
        } catch (\Exception $e) {
            throw new \Exception('Gagal membuat detail user: ' . $e->getMessage());
        }
    }

    private function daftarUjikompetensi($userId, $ujiKompetensiId)
    {
        try {
            $data = \App\Models\ListSiswaUjikom::create([
                'user_id' => $userId,
                'uji_kompetensi_id' => $ujiKompetensiId,
            ]);
            event(new SiswaMendaftarUjikom($data->toArray()));
        } catch (\Exception $e) {
            throw new \Exception('Gagal mendaftarkan ujikompetensi: ' . $e->getMessage());
        }
    }
}
