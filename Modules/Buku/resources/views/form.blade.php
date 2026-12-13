@extends('layouts.app')
@section('title', $buku->exists ? 'Edit Buku' : 'Tambah Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</h4>

                <form action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}"
                      method="POST" novalidate>
                    @csrf
                    @if($buku->exists) @method('PUT') @endif

                    @foreach([
                        'judul' => ['Judul', 'text'],
                        'penulis' => ['Penulis', 'text'],
                        'penerbit' => ['Penerbit', 'text'],
                        'tahun_terbit' => ['Tahun Terbit', 'number'],
                        'stok' => ['Stok', 'number'],
                    ] as $field => [$label, $type])
                        <div class="mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <input type="{{ $type }}" name="{{ $field }}"
                                   value="{{ old($field, $buku->$field) }}"
                                   class="form-control @error($field) is-invalid @enderror">
                            @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach

                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
