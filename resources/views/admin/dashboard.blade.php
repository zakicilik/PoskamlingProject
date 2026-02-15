@extends('layouts.views')

@section('content')

<h3>Dashboard Admin</h3>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Pelapor</th>
            <th>Isi Laporan</th>
            <th>Status</th>
            <th>Tanggapan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pengaduans as $key => $p)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->isi_laporan }}</td>
            <td>
                <span class="badge bg-info">{{ $p->status }}</span>
            </td>
            <td>
                {{ $p->tanggapan->tanggapan ?? '-' }}
            </td>
            <<td>
                @if($p->status == 'proses')
                <form action="{{ route('admin.updateStatus', $p->id) }}" method="POST">
                    @csrf
                    <button class="badge bg-warning border-0">
                        proses (klik)
                    </button>
                </form>

                @elseif($p->status == 'pending')
                <span class="badge bg-info">pending</span>

                @elseif($p->status == 'selesai')
                <span class="badge bg-success">selesai</span>
                @endif
                </td>

        </tr>
        @endforeach
    </tbody>
</table>

@endsection