<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghuni = Penghuni::with(['user', 'kamar'])->latest()->get();
        return view('penghuni.index', compact('penghuni'));
    }

    public function create()
    {
        $users = User::where('role', '!=', 'admin')->doesntHave('penghuni')->get();
        $kamar = Kamar::where('status', 'tersedia')->get();
        return view('penghuni.create', compact('users', 'kamar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id|unique:penghuni,user_id',
            'kamar_id'      => 'required|exists:kamar,id',
            'nik'           => 'required|digits:16|unique:penghuni,nik',
            'no_hp'         => 'required|max:15',
            'tanggal_masuk' => 'required|date',
        ]);

        Penghuni::create([
            'user_id'       => $request->user_id,
            'kamar_id'      => $request->kamar_id,
            'nik'           => $request->nik,
            'no_hp'         => $request->no_hp,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status_huni'   => 'aktif',
        ]);

        // Otomatis ubah status kamar menjadi terisi
        Kamar::where('id', $request->kamar_id)->update(['status' => 'terisi']);

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil ditambahkan!');
    }

    public function edit(Penghuni $penghuni)
    {
        $kamar = Kamar::where('status', 'tersedia')
            ->orWhere('id', $penghuni->kamar_id)
            ->get();

        return view('penghuni.edit', compact('penghuni', 'kamar'));
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $request->validate([
            'kamar_id'      => 'required|exists:kamar,id',
            'nik'           => 'required|digits:16|unique:penghuni,nik,' . $penghuni->id,
            'no_hp'         => 'required|max:15',
            'tanggal_masuk' => 'required|date',
            'status_huni'   => 'required|in:aktif,keluar',
        ]);

        // Jika pindah kamar, kosongkan kamar lama
        if ($penghuni->kamar_id != $request->kamar_id) {
            Kamar::where('id', $penghuni->kamar_id)->update(['status' => 'tersedia']);
        }

        // Sesuaikan status kamar baru berdasarkan status huni
        $statusKamarBaru = $request->status_huni === 'aktif' ? 'terisi' : 'tersedia';
        Kamar::where('id', $request->kamar_id)->update(['status' => $statusKamarBaru]);

        $penghuni->update([
            'kamar_id'      => $request->kamar_id,
            'nik'           => $request->nik,
            'no_hp'         => $request->no_hp,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status_huni'   => $request->status_huni,
        ]);

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil diperbarui!');
    }

    public function destroy(Penghuni $penghuni)
    {
        Kamar::where('id', $penghuni->kamar_id)->update(['status' => 'tersedia']);
        $penghuni->delete();

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil dihapus!');
    }
}