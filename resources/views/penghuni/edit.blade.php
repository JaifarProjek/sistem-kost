@extends('layouts.app')
@section('title', 'Edit Penghuni')

@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white">
        <h5 class="mb-0">Edit Data Penghuni: {{ $penghuni->user->name ?? '' }}</h5>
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

        <form action="{{ route('penghuni.update', $penghuni->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kamar</label>
                <select name="kamar_id" class="form-select" required>
                    @foreach($kamar as $k)
                        <option value="{{ $k->id }}" {{ $penghuni->kamar_id == $k->id ? 'selected' : '' }}>
                            {{ $k->nomor_kamar }} - {{ $k->tipe_kamar }} ({{ ucfirst($k->status) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">NIK (16 Digit)</label>
                <input type="text" name="nik" class="form-control" maxlength="16" value="{{ old('nik', $penghuni->nik) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control" maxlength="15" value="{{ old('no_hp', $penghuni->no_hp) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $penghuni->tanggal_masuk) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Huni</label>
                <select name="status_huni" class="form-select" required>
                    <option value="aktif" {{ $penghuni->status_huni == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="keluar" {{ $penghuni->status_huni == 'keluar' ? 'selected' : '' }}>Keluar</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update Data</button>
            </div>
        </form>
    </div>
</div>
@endsection