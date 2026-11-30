<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $pembayaran = Pembayaran::with(['penghuni.user', 'penghuni.kamar'])->latest()->get();
        } else {
            $penghuni = Auth::user()->penghuni;
            $pembayaran = $penghuni
                ? Pembayaran::with(['penghuni.kamar'])->where('penghuni_id', $penghuni->id)->latest()->get()
                : collect();
        }

        return view('pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $penghuni = Penghuni::with(['user', 'kamar'])->where('status_huni', 'aktif')->get();
        return view('pembayaran.create', compact('penghuni'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'penghuni_id'   => 'required|exists:penghuni,id',
            'bulan_tagihan' => 'required|string|max:50',
            'jumlah_bayar'  => 'required|integer|min:1',
        ]);

        Pembayaran::create([
            'penghuni_id'   => $request->penghuni_id,
            'bulan_tagihan' => $request->bulan_tagihan,
            'jumlah_bayar'  => $request->jumlah_bayar,
            'status_bayar'  => 'belum_lunas',
        ]);

        return redirect()->route('pembayaran.index')->with('success', 'Tagihan pembayaran berhasil dibuat!');
    }

    public function uploadBukti(Request $request, Pembayaran $pembayaran)
    {
        $penghuni = Auth::user()->penghuni;
        if (!$penghuni || $pembayaran->penghuni_id !== $penghuni->id) {
            abort(403);
        }

        $request->validate([
            'tanggal_bayar' => 'required|date',
            'bukti_bayar'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($pembayaran->bukti_bayar) {
            Storage::disk('public')->delete($pembayaran->bukti_bayar);
        }

        $path = $request->file('bukti_bayar')->store('bukti_bayar', 'public');

        $pembayaran->update([
            'tanggal_bayar' => $request->tanggal_bayar,
            'bukti_bayar'   => $path,
            'status_bayar'  => 'menunggu_verifikasi',
        ]);

        return redirect()->route('pembayaran.index')->with('success', 'Bukti transfer berhasil diunggah! Menunggu verifikasi admin.');
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status_bayar' => 'required|in:lunas,belum_lunas',
        ]);

        $pembayaran->update([
            'status_bayar' => $request->status_bayar,
        ]);

        return redirect()->route('pembayaran.index')->with('success', 'Status pembayaran berhasil diperbarui!');
    }
    public function edit(Pembayaran $pembayaran)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $penghuni = Penghuni::with(['user', 'kamar'])->get();
        return view('pembayaran.edit', compact('pembayaran', 'penghuni'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'penghuni_id'   => 'required|exists:penghuni,id',
            'bulan_tagihan' => 'required|string|max:50',
            'jumlah_bayar'  => 'required|integer|min:1',
            'tanggal_bayar' => 'nullable|date',
            'status_bayar'  => 'required|in:belum_lunas,menunggu_verifikasi,lunas',
        ]);

        $pembayaran->update([
            'penghuni_id'   => $request->penghuni_id,
            'bulan_tagihan' => $request->bulan_tagihan,
            'jumlah_bayar'  => $request->jumlah_bayar,
            'tanggal_bayar' => $request->tanggal_bayar,
            'status_bayar'  => $request->status_bayar,
        ]);

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui!');
    }
    public function destroy(Pembayaran $pembayaran)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($pembayaran->bukti_bayar) {
            Storage::disk('public')->delete($pembayaran->bukti_bayar);
        }

        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus!');
    }
}