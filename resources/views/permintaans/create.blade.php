@extends('layouts.app')

@section('title', 'Ajukan Surat')

@section('content')
    <h2>Ajukan Jenis Surat</h2>
    <form method="POST" action="{{ route('permintaan.store') }}">
        @csrf
        <label for="jenis_surat_id">Jenis surat</label>
        <select id="jenis_surat_id" name="jenis_surat_id" required>
            <option value="">Pilih jenis surat</option>
            @foreach ($jenisSurats as $jenisSurat)
                <option value="{{ $jenisSurat->id }}" @selected(old('jenis_surat_id') == $jenisSurat->id)>
                    {{ $jenisSurat->kode }} — {{ $jenisSurat->nama }}
                </option>
            @endforeach
        </select>

        <label for="catatan">Catatan pemohon (maksimal 200 karakter)</label>
        <textarea id="catatan" name="catatan" maxlength="200" required>{{ old('catatan') }}</textarea>

        <button type="submit">Kirim permintaan</button>
    </form>
@endsection
