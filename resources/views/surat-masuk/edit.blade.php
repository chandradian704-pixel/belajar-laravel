@extends('layouts.app')

@section('title', 'Edit Surat Masuk')

@section('content')
    <h1>Edit Surat Masuk</h1>

    <form action="{{ route('surat-masuk.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>
            Nomor Surat:<br>
            <input name="nomor_surat" value="{{ old('nomor_surat', $surat->nomor_surat) }}">
            @error('nomor_surat')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            Tanggal:<br>
            <input type="date" name="tanggal" value="{{ old('tanggal', $surat->tanggal) }}">
            @error('tanggal')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            Pengirim:<br>
            <input name="pengirim" value="{{ old('pengirim', $surat->pengirim) }}">
            @error('pengirim')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            Perihal:<br>
            <input name="perihal" value="{{ old('perihal', $surat->perihal) }}">
            @error('perihal')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            Keterangan:<br>
            <textarea name="keterangan">{{ old('keterangan', $surat->keterangan) }}</textarea>
            @error('keterangan')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="category_id">
                <option value="">-- Tanpa kategori --</option>
                @foreach ($categories as $kategori)
                    <option value="{{ $kategori->id }}"
                        @selected(old('category_id', $surat->category_id ?? '') == $kategori->id)>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Lampiran (PDF/JPG/PNG, maks. 2 MB)</label><br>
            <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png">
            @error('lampiran')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('surat-masuk.index') }}">Batal</a>
    </form>
@endsection