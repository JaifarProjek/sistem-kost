@extends('layouts.app')
@section('title', 'Data Kamar - SIM-KOST')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Kamar Kost</h4>
    <a href="{{ route('kamar.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kamar
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nomor Kamar</th>
                        <th>Tipe Kamar</th>
                        <th>Harga / Bulan</th>
                        <th>Status</th>
                        <th>Fasilitas</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kamars as $kamar)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $kamar->nomor_kamar }}</td>
                            <td>{{ $kamar->tipe_kamar }}</td>
                            <td>Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $kamar->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ strtoupper($kamar->status) }}
                                </span>
                            </td>
                            <td>{{ $kamar->fasilitas ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('kamar.edit', $kamar->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('kamar.destroy', $kamar->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kamar {{ $kamar->nomor_kamar }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection