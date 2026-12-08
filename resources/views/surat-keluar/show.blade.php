@extends('layouts.app')

@section('title', 'Detail Surat Keluar')

@section('content')
    <h1>Detail Surat Keluar</h1>

    <p><strong>Nomor:</strong> {{ $surat->nomor_surat }}</p>
    <p><strong>Tanggal:</strong> {{ $surat->tanggal }}</p>
    <p><strong>Tujuan:</strong> {{ $surat->tujuan }}</p>
    <p><strong>Perihal:</strong> {{ $surat->perihal }}</p>
    <p><strong>Keterangan:</strong> {{ $surat->keterangan ?? '-' }}</p>
    <p><strong>Kategori:</strong> {{ $surat->category?->nama ?? 'Tanpa kategori' }}</p>

    @if ($surat->lampiran)
        <p><strong>Lampiran:</strong>
            <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank" rel="noopener">
                Lihat lampiran
            </a>
        </p>
    @endif

    <a href="{{ route('surat-keluar.index') }}">
        Kembali ke daftar
    </a>
@endsection