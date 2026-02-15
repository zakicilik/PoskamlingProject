@extends('layouts.views')

@section('content')

<div class="container mt-4">

    <h3 class="mb-4">📋 Dashboard Petugas</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelapor</th>
                <th>Isi Laporan</th>
                <th>Status</th>
                <th>Tanggapan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengaduans as $key => $pengaduan)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $pengaduan->created_at->format('d M Y') }}</td>
                <td>{{ $pengaduan->user->name }}</td>
                <td>{{ $pengaduan->isi_laporan }}</td>

                {{-- STATUS --}}
                <td>
                    @if($pengaduan->status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif($pengaduan->status == 'ditanggapi')
                        <span class="badge bg-success">Ditanggapi</span>
                    @endif
                </td>

                {{-- KOLOM TANGGAPAN (MENAMPILKAN ISI YANG SUDAH DIISI) --}}
                <td>
                    @if($pengaduan->tanggapan)
                        <div class="alert alert-success p-2 mb-0">
                            {{ $pengaduan->tanggapan->tanggapan }}
                        </div>
                    @else
                        <span class="text-muted">Belum Ada</span>
                    @endif
                </td>

                {{-- FORM TIDAK HILANG --}}
                <td>
                    <form action="{{ route('tanggapan.store', $pengaduan->id) }}" method="POST">
                        @csrf

                        <textarea name="tanggapan"
                                  class="form-control mb-2"
                                  required>{{ $pengaduan->tanggapan->tanggapan ?? '' }}</textarea>

                        <button class="btn btn-primary btn-sm">
                            {{ $pengaduan->tanggapan ? 'Update' : 'Kirim' }}
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
