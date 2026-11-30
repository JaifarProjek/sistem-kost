@extends('layouts.app')
@section('title', 'Tambah Penghuni')

@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white">
        <h5 class="mb-0">Tambah Penghuni Baru</h5>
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

        <form action="{{ route('penghuni.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih Akun User</label>
                <select name="user_id" class="form-select" required>
                    <option value="">-- Pilih User --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Kamar (Tersedia)</label>
                <select name="kamar_id" class="form-select" required>
                    <option value="">-- Pilih Kamar --</option>
                    @foreach($kamar as $k)
                        <option value="{{ $k->id }}" {{ old('kamar_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nomor_kamar }} - {{ $k->tipe_kamar }} (Rp {{ number_format($k->harga_bulanan, 0, ',', '.') }}/bln)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">NIK (16 Digit)</label>
                <input type="text" name="nik" class="form-control" maxlength="16" value="{{ old('nik') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control" maxlength="15" value="{{ old('no_hp') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection