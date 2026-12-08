@extends('layouts.app')

@section('title', 'Daftar Surat Keluar')

@section('content')
    <h1>Daftar Surat Keluar</h1>

    @can('manage-letters')
        <a href="{{ route('surat-keluar.create') }}">+ Tambah Surat</a>
    @endcan

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form method="GET" action="{{ route('surat-keluar.index') }}">
        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Nomor, tujuan, atau perihal">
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
        <a href="{{ route('surat-keluar.index') }}">Reset</a>
    </form>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Surat</th>
                <th>Tanggal</th>
                <th>Tujuan</th>
                <th>Perihal</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($suratKeluar as $surat)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $surat->nomor_surat }}</td>
                    <td>{{ $surat->tanggal }}</td>
                    <td>{{ $surat->tujuan }}</td>
                    <td>{{ $surat->perihal }}</td>
                    <td>{{ $surat->category?->nama ?? 'Tanpa kategori' }}</td>
                    <td>
                        <a href="{{ route('surat-keluar.show', $surat->id) }}">
                            Detail
                        </a>

                        @can('manage-letters')
                            <a href="{{ route('surat-keluar.edit', $surat->id) }}">
                                Edit
                            </a>
                            <form action="{{ route('surat-keluar.destroy', $surat->id) }}"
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
                    <td colspan="7">Belum ada surat keluar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div>
        @if ($suratKeluar->previousPageUrl())
            <a href="{{ $suratKeluar->previousPageUrl() }}">Sebelumnya</a>
        @endif
        Halaman {{ $suratKeluar->currentPage() }} dari {{ $suratKeluar->lastPage() }}
        @if ($suratKeluar->nextPageUrl())
            <a href="{{ $suratKeluar->nextPageUrl() }}">Berikutnya</a>
        @endif
    </div>
@endsection