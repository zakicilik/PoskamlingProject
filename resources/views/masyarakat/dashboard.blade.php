@extends('layouts.views')

@section('content')

<a href="{{ route('pengaduan.create') }}" class="btn btn-primary mb-3">
    + Buat Pengaduan
</a>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Isi Laporan</th>
            <th>Status</th>
            <th>Tanggapan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pengaduans as $key => $pengaduan)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $pengaduan->created_at->format('d M Y') }}</td>
            <td>{{ $pengaduan->isi_laporan }}</td>

            {{-- STATUS --}}
            <td>
                @if($pengaduan->status == 'pending')
                <span class="badge bg-warning">Pending</span>
                @elseif($pengaduan->status == 'terverifikasi')
                <span class="badge bg-info">Terverifikasi</span>
                @elseif($pengaduan->status == 'ditanggapi')
                <span class="badge bg-success">Ditanggapi</span>
                @else
                <span class="badge bg-secondary">{{ $pengaduan->status }}</span>
                @endif
            </td>


            {{-- TANGGAPAN --}}
            <td>
                @if($pengaduan->tanggapan)
                {{ $pengaduan->tanggapan->tanggapan }}
                @else
                <span class="text-muted">Menunggu Proses</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection