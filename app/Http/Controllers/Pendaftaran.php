<?php

namespace App\Http\Controllers;

use App\Events\SiswaMendaftarUjikom;
use App\Http\Requests\PendaftaranRequest;
use App\Jobs\TestJob;
use App\Models\DetailUser;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class Pendaftaran extends Controller
{
    public function index()
    {
        $ujiKompetensis = \App\Models\UjiKompetensi::with('program')->get();
        $instansis = \App\Models\Instansi::all();
        // Run TestJob
        TestJob::dispatch();
        return view('pendaftaran.index', compact('ujiKompetensis', 'instansis'));
    }
    public function store(PendaftaranRequest $request)
    {

        try {
            DB::beginTransaction();

            $validated = $request->validated();

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $this->createDetailUser($user->id, $validated);
            $this->daftarUjikompetensi($user->id, $validated['uji_kompetensi_id']);
            $user->assignRole(Role::findByName('peserta', 'web'));
            DB::commit();

            return redirect('dashboard-ujikom/login')->with('success', 'Pendaftaran berhasil! Silakan login dengan akun Anda.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Pendaftaran gagal: ' . $e->getMessage());
        }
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
                'instansi_id' => $validated['instansi_id'] ?? null,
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
