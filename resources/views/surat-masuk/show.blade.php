@extends('layouts.app')

@section('title', 'Detail Surat Masuk')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Detail Surat Masuk
        </h1>
    </div>

    <div class="max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="space-y-4 text-sm text-gray-700">
            <p>
                <strong class="text-gray-900">Nomor:</strong>
                {{ $surat->nomor_surat }}
            </p>

            <p>
                <strong class="text-gray-900">Tanggal:</strong>
                {{ $surat->tanggal }}
            </p>

            <p>
                <strong class="text-gray-900">Pengirim:</strong>
                {{ $surat->pengirim }}
            </p>

            <p>
                <strong class="text-gray-900">Perihal:</strong>
                {{ $surat->perihal }}
            </p>

            <p>
                <strong class="text-gray-900">Keterangan:</strong>
                {{ $surat->keterangan ?? '-' }}
            </p>

            <p>
                <strong class="text-gray-900">Kategori:</strong>
                {{ $surat->category?->nama ?? 'Tanpa kategori' }}
            </p>

            @if ($surat->lampiran)
                <p>
                    <strong class="text-gray-900">Lampiran:</strong>
                    <a href="{{ asset('storage/' . $surat->lampiran) }}"
                       target="_blank"
                       rel="noopener"
                       class="text-blue-600 hover:underline">
                        Lihat lampiran
                    </a>
                </p>
            @endif
        </div>

        <div class="mt-6 border-t border-gray-200 pt-4">
            <a href="{{ route('surat-masuk.index') }}"
               class="inline-block rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Kembali ke daftar
            </a>
        </div>
    </div>
@endsection
