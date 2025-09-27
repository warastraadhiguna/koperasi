<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

    public function update(Request $request)
    {

        $user = $request->user();

        // Validasi: password opsional; jika diisi harus sama dengan retype_password
        $validated = $request->validate([
            'address'          => ['nullable', 'string', 'max:2000'],
            'password'         => ['nullable', 'string', 'min:8', 'max:191'],
            'retype_password'  => ['nullable', 'same:password'],
        ], [
            'password.min' => 'Password minimal 8 karakter',
            'retype_password.same' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Siapkan data yang akan disimpan
        $data = [];

        // Alamat boleh null
        $data['address'] = $validated['address'] ?? null;

        // Password hanya diupdate jika diisi
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        // Simpan jika ada perubahan
        if (!empty($data)) {
            $user->fill($data)->save();
        }

        // Notifikasi
        if (class_exists(Alert::class)) {
            Alert::success('Sukses', 'Akun berhasil diperbarui.');
        }

        return back()->with('success', 'Akun berhasil diperbarui.');

    }
}