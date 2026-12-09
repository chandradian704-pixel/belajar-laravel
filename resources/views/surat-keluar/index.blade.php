@extends('layouts.app')

@section('title', 'Daftar Surat Keluar')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-800">
            Daftar Surat Keluar
        </h1>

        @can('manage-letters')
            <a href="{{ route('surat-keluar.create') }}"
               class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                + Tambah Surat
            </a>
        @endcan
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 rounded-lg border border-gray-200 bg-white p-4">
        <form method="GET" action="{{ route('surat-keluar.index') }}"
              class="flex flex-wrap items-center gap-3">

            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Nomor, tujuan, atau perihal"
                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm sm:w-64">

            <select name="category_id"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm sm:w-48">
                <option value="">Semua kategori</option>
                @foreach ($categories as $kategori)
                    <option value="{{ $kategori->id }}"
                        @selected(request('category_id') == $kategori->id)>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                Cari / Filter
            </button>

            <a href="{{ route('surat-keluar.index') }}"
               class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Reset
            </a>
        </form>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm text-gray-700">
            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">No.</th>
                    <th class="px-4 py-3">Nomor Surat</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Tujuan</th>
                    <th class="px-4 py-3">Perihal</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse ($suratKeluar as $surat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $surat->nomor_surat }}</td>
                        <td class="px-4 py-3">{{ $surat->tanggal }}</td>
                        <td class="px-4 py-3">{{ $surat->tujuan }}</td>
                        <td class="px-4 py-3">{{ $surat->perihal }}</td>
                        <td class="px-4 py-3">
                            {{ $surat->category?->nama ?? 'Tanpa kategori' }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('surat-keluar.show', $surat->id) }}"
                                   class="text-blue-600 hover:underline">
                                    Detail
                                </a>

                                @can('manage-letters')
                                    <a href="{{ route('surat-keluar.edit', $surat->id) }}"
                                       class="text-yellow-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('surat-keluar.destroy', $surat->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Hapus surat ini?')"
                                                class="text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            Belum ada surat keluar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 text-sm text-gray-600">
        <div>
            @if ($suratKeluar->previousPageUrl())
                <a href="{{ $suratKeluar->previousPageUrl() }}"
                   class="rounded-md border border-gray-300 px-3 py-2 hover:bg-gray-100">
                    Sebelumnya
                </a>
            @endif
        </div>

        <span>
            Halaman {{ $suratKeluar->currentPage() }} dari {{ $suratKeluar->lastPage() }}
        </span>

        <div>
            @if ($suratKeluar->nextPageUrl())
                <a href="{{ $suratKeluar->nextPageUrl() }}"
                   class="rounded-md border border-gray-300 px-3 py-2 hover:bg-gray-100">
                    Berikutnya
                </a>
            @endif
        </div>
    </div>
@endsection
