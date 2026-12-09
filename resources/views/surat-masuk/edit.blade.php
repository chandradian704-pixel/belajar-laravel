@extends('layouts.app')

@section('title', 'Edit Surat Masuk')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Edit Surat Masuk
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Perbarui informasi surat masuk berikut.
        </p>
    </div>

    <div class="max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <form action="{{ route('surat-masuk.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Nomor Surat
                </label>
                <input name="nomor_surat" value="{{ old('nomor_surat', $surat->nomor_surat) }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                @error('nomor_surat')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal
                </label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $surat->tanggal) }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                @error('tanggal')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Pengirim
                </label>
                <input name="pengirim" value="{{ old('pengirim', $surat->pengirim) }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                @error('pengirim')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Perihal
                </label>
                <input name="perihal" value="{{ old('perihal', $surat->perihal) }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                @error('perihal')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Keterangan
                </label>
                <textarea name="keterangan" rows="4"
                          class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">{{ old('keterangan', $surat->keterangan) }}</textarea>
                @error('keterangan')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Kategori
                </label>
                <select name="category_id"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    <option value="">-- Tanpa kategori --</option>
                    @foreach ($categories as $kategori)
                        <option value="{{ $kategori->id }}"
                            @selected(old('category_id', $surat->category_id ?? '') == $kategori->id)>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Lampiran (PDF/JPG/PNG, maks. 2 MB)
                </label>
                <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                @error('lampiran')
                    <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                        class="rounded-md bg-blue-600 px-5 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>

                <a href="{{ route('surat-masuk.index') }}"
                   class="rounded-md border border-gray-300 px-5 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
