@extends('layouts.app')
@section('title', 'Buat Tagihan Pembayaran')

@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white">
        <h5 class="mb-0">Buat Tagihan Pembayaran Baru</h5>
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

        <form action="{{ route('pembayaran.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih Penghuni Aktif</label>
                <select name="penghuni_id" id="penghuni_id" class="form-select" required>
                    <option value="" data-harga="">-- Pilih Penghuni --</option>
                    @foreach($penghuni as $p)
                        <option value="{{ $p->id }}" data-harga="{{ $p->kamar->harga_bulanan ?? 0 }}" {{ old('penghuni_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->user->name ?? '-' }} - Kamar {{ $p->kamar->nomor_kamar ?? '-' }} (Rp {{ number_format($p->kamar->harga_bulanan ?? 0, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Bulan Tagihan</label>
                <input type="text" name="bulan_tagihan" class="form-control" placeholder="Contoh: Desember 2026" value="{{ old('bulan_tagihan') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Tagihan (Rp)</label>
                <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control" value="{{ old('jumlah_bayar') }}" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Tagihan</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('penghuni_id').addEventListener('change', function () {
        const harga = this.options[this.selectedIndex].getAttribute('data-harga');
        document.getElementById('jumlah_bayar').value = harga || '';
    });
</script>
@endsection