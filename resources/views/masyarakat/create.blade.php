@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    
    <div class="card shadow-lg p-4" style="width: 500px; border-radius: 15px;">
        <h3 class="text-center mb-4">Buat Pengaduan</h3>

        <form action="{{ route('pengaduan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Isi Pengaduan</label>
                <textarea name="isi_laporan" rows="4" 
                          class="form-control @error('isi_laporan') is-invalid @enderror" 
                          placeholder="Tulis isi pengaduan..." required></textarea>

                @error('isi_laporan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    Kirim Pengaduan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
