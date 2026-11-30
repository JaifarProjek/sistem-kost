@extends('layouts.app')
@section('title', 'Data Pembayaran')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            {{ Auth::user()->role === 'admin' ? 'Daftar Tagihan & Pembayaran Kost' : 'Tagihan & Pembayaran Saya' }}
        </h5>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('pembayaran.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Buat Tagihan
            </a>
        @endif
    </div>
    <div class="card-body table-responsive">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Notifikasi khusus penghuni jika ada pembayaran yang ditolak admin --}}
        @if(Auth::user()->role !== 'admin' && $pembayaran->where('status_bayar', 'belum_lunas')->whereNotNull('bukti_bayar')->count() > 0)
            <div class="alert alert-danger" role="alert">
                <strong>Verifikasi Pembayaran Ditolak!</strong> Bukti transfer yang kamu unggah sebelumnya ditolak oleh Admin. Silakan periksa kembali dan unggah ulang bukti transfer yang valid.
            </div>
        @endif

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    @if(Auth::user()->role === 'admin')
                        <th>Penghuni & Kamar</th>
                    @endif
                    <th>Bulan Tagihan</th>
                    <th>Jumlah Bayar</th>
                    <th>Tgl Bayar</th>
                    <th>Bukti Transfer</th>
                    <th>Status</th>
                    <th style="min-width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaran as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    @if(Auth::user()->role === 'admin')
                        <td>
                            <strong>{{ $item->penghuni->user->name ?? '-' }}</strong><br>
                            <small class="text-muted">Kamar {{ $item->penghuni->kamar->nomor_kamar ?? '-' }}</small>
                        </td>
                    @endif
                    <td>{{ $item->bulan_tagihan }}</td>
                    <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>{{ $item->tanggal_bayar ?? '-' }}</td>
                    <td>
                        @if($item->bukti_bayar)
                            <a href="{{ asset('storage/' . $item->bukti_bayar) }}" target="_blank" class="btn btn-outline-info btn-sm">
                                Lihat Bukti
                            </a>
                        @else
                            <span class="text-muted small">Belum diunggah</span>
                        @endif
                    </td>
                    <td>
                        @if($item->status_bayar === 'lunas')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($item->status_bayar === 'menunggu_verifikasi')
                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                        @elseif($item->status_bayar === 'belum_lunas' && $item->bukti_bayar)
                            <span class="badge bg-danger">Verifikasi Ditolak</span>
                        @else
                            <span class="badge bg-secondary">Belum Lunas</span>
                        @endif
                    </td>
                    <td>
                        @if(Auth::user()->role === 'admin')
                            @if($item->status_bayar === 'menunggu_verifikasi')
                                <form action="{{ route('pembayaran.verifikasi', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_bayar" value="lunas">
                                    <button type="submit" class="btn btn-success btn-sm">Terima</button>
                                </form>
                                <form action="{{ route('pembayaran.verifikasi', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_bayar" value="belum_lunas">
                                    <button type="submit" class="btn btn-secondary btn-sm">Tolak</button>
                                </form>
                            @endif

                            <a href="{{ route('pembayaran.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('pembayaran.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus tagihan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        @else
                            @if($item->status_bayar !== 'lunas')
                                @if($item->status_bayar === 'belum_lunas' && $item->bukti_bayar)
                                    <small class="text-danger fw-semibold d-block mb-1">
                                        *Bukti ditolak, silakan upload ulang:
                                    </small>
                                @endif
                                <form action="{{ route('pembayaran.upload', $item->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="date" name="tanggal_bayar" class="form-control form-control-sm mb-1" value="{{ date('Y-m-d') }}" required>
                                    <input type="file" name="bukti_bayar" class="form-control form-control-sm mb-1" accept="image/*" required>
                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                        {{ $item->bukti_bayar ? 'Upload Ulang Bukti' : 'Upload Bukti' }}
                                    </button>
                                </form>
                            @else
                                <span class="text-success small fw-semibold">
                                    <i class="bi bi-check-circle-fill"></i> Pembayaran Lunas
                                </span>
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ Auth::user()->role === 'admin' ? 8 : 7 }}" class="text-center text-muted">
                        Belum ada data tagihan pembayaran.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection