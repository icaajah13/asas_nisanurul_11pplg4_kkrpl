<?php

namespace App\Http\Controllers;

use App\Models\ProfilPembuat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilPembuatController extends Controller
{
    // Menampilkan Profil Pembuat
    public function show()
    {
        $profil = ProfilPembuat::firstOrCreate(
            ['id' => 1],
            [
                'nama' => 'Nisa',
                'kelas' => '11 PPLG 4',
                'email' => 'nisanuruljanah@gmail.com',
                'tentang' => 'Saya merupakan siswi jurusan PPLG.',
            ]
        );

        return view('profile', compact('profil'));
    }

    // Menampilkan Form Edit Profil
    public function edit()
    {
        $profil = ProfilPembuat::firstOrCreate(
            ['id' => 1],
            [
                'nama' => 'Nisa',
                'kelas' => '11 PPLG 4',
                'email' => 'nisanuruljanah@gmail.com',
                'tentang' => 'Saya merupakan siswi jurusan PPLG.',
            ]
        );

        return view('profile-edit', compact('profil'));
    }

    // Menyimpan Perubahan Profil
    public function update(Request $request)
    {
        $profil = ProfilPembuat::firstOrFail();

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'tentang' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($profil->foto) {
                Storage::disk('public')->delete($profil->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('profil-pembuat', 'public');
        }

        $profil->update($validated);

        return redirect()->route('about')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
