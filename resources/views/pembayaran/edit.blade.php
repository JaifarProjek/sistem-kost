@extends('layouts.app')
@section('title', 'Edit Tagihan Pembayaran')

@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white">
        <h5 class="mb-0">Edit Data Pembayaran</h5>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Penghuni</label>
                <select name="penghuni_id" class="form-select" required>
                    @foreach($penghuni as $p)
                        <option value="{{ $p->id }}" {{ $pembayaran->penghuni_id == $p->id ? 'selected' : '' }}>
                            {{ $p->user->name ?? '-' }} - Kamar {{ $p->kamar->nomor_kamar ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Bulan Tagihan</label>
                <input type="text" name="bulan_tagihan" class="form-control" value="{{ old('bulan_tagihan', $pembayaran->bulan_tagihan) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Tagihan (Rp)</label>
                <input type="number" name="jumlah_bayar" class="form-control" value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Bayar (Opsional)</label>
                <input type="date" name="tanggal_bayar" class="form-control" value="{{ old('tanggal_bayar', $pembayaran->tanggal_bayar) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status Pembayaran</label>
                <select name="status_bayar" class="form-select" required>
                    <option value="belum_lunas" {{ $pembayaran->status_bayar == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    <option value="menunggu_verifikasi" {{ $pembayaran->status_bayar == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="lunas" {{ $pembayaran->status_bayar == 'lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update Pembayaran</button>
            </div>
        </form>
    </div>
</div>
@endsection