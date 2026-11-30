@extends('layouts.app')
@section('title', 'Tambah Kamar - SIM-KOST')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Kamar Baru</div>
            <div class="card-body">
                <form action="{{ route('kamar.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nomor Kamar</label>
                        <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}" placeholder="Contoh: A-02" class="form-control @error('nomor_kamar') is-invalid @enderror" required>
                        @error('nomor_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe Kamar</label>
                        <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar') }}" placeholder="Contoh: Reguler / VIP AC" class="form-control @error('tipe_kamar') is-invalid @enderror" required>
                        @error('tipe_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Bulanan (Rp)</label>
                        <input type="number" name="harga_bulanan" value="{{ old('harga_bulanan') }}" placeholder="Contoh: 850000" class="form-control @error('harga_bulanan') is-invalid @enderror" required>
                        @error('harga_bulanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Awal</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="tersedia" {{ old('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="terisi" {{ old('status') === 'terisi' ? 'selected' : '' }}>Terisi</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fasilitas</label>
                        <textarea name="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror" placeholder="Kasur, Lemari, WiFi, dll.">{{ old('fasilitas') }}</textarea>
                        @error('fasilitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Kamar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection