@extends('layouts.app')
@section('title', 'Data Penghuni')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Penghuni Kost</h5>
        <a href="{{ route('penghuni.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Penghuni
        </a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Penghuni</th>
                    <th>Kamar</th>
                    <th>Harga / Bulan</th>
                    <th>NIK</th>
                    <th>No. HP</th>
                    <th>Tgl Masuk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penghuni as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>
                        <strong>{{ $item->kamar->nomor_kamar ?? '-' }}</strong><br>
                        <small class="text-muted">{{ $item->kamar->tipe_kamar ?? '' }}</small>
                    </td>
                    <td>Rp {{ number_format($item->kamar->harga_bulanan ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>{{ $item->tanggal_masuk }}</td>
                    <td>
                        <span class="badge bg-{{ $item->status_huni == 'aktif' ? 'success' : 'secondary' }}">
                            {{ ucfirst($item->status_huni) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('penghuni.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('penghuni.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data penghuni ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">Belum ada data penghuni.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection