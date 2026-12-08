@extends('layouts.app')

@section('title', 'Daftar Surat Masuk')

@section('content')
    <h1>Daftar Surat Masuk</h1>

    @can('manage-letters')
        <a href="{{ route('surat-masuk.create') }}">+ Tambah Surat</a>
    @endcan

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form method="GET" action="{{ route('surat-masuk.index') }}">
        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Nomor, pengirim, atau perihal">
        <select name="category_id">
            <option value="">Semua kategori</option>
            @foreach ($categories as $kategori)
                <option value="{{ $kategori->id }}"
                    @selected(request('category_id') == $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
        <button type="submit">Cari / Filter</button>
        <a href="{{ route('surat-masuk.index') }}">Reset</a>
    </form>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Surat</th>
                <th>Tanggal</th>
                <th>Pengirim</th>
                <th>Perihal</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($suratMasuk as $surat)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $surat->nomor_surat }}</td>
                    <td>{{ $surat->tanggal }}</td>
                    <td>{{ $surat->pengirim }}</td>
                    <td>{{ $surat->perihal }}</td>
                    <td>{{ $surat->category?->nama ?? 'Tanpa kategori' }}</td>
                    <td>
                        <a href="{{ route('surat-masuk.show', $surat->id) }}">
                            Detail
                        </a>

                        @can('manage-letters')
                            <a href="{{ route('surat-masuk.edit', $surat->id) }}">
                                Edit
                            </a>
                            <form action="{{ route('surat-masuk.destroy', $surat->id) }}"
                                  method="POST" style="display: inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Hapus surat ini?')">
                                    Hapus
                                </button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada surat masuk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div>
        @if ($suratMasuk->previousPageUrl())
            <a href="{{ $suratMasuk->previousPageUrl() }}">Sebelumnya</a>
        @endif
        Halaman {{ $suratMasuk->currentPage() }} dari {{ $suratMasuk->lastPage() }}
        @if ($suratMasuk->nextPageUrl())
            <a href="{{ $suratMasuk->nextPageUrl() }}">Berikutnya</a>
        @endif
    </div>
@endsection