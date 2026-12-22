@extends('layouts.app')

@section('title', 'Detail Permintaan')

@section('content')
    <h2>Detail Permintaan</h2>
    <dl>
        <dt>Kode</dt>
        <dd>{{ $permintaan->kode }}</dd>
        <dt>Pemohon</dt>
        <dd>{{ $permintaan->user->name }}</dd>
        <dt>Jenis surat</dt>
        <dd>{{ $permintaan->jenisSurat->nama }}</dd>
        <dt>Catatan pemohon</dt>
        <dd>{{ $permintaan->catatan }}</dd>
        <dt>Status</dt>
        <dd>{{ $permintaan->status }}</dd>
        <dt>Catatan admin</dt>
        <dd>{{ $permintaan->catatan_admin }}</dd>
    </dl>
    <a href="{{ route('permintaan.index') }}">Kembali ke daftar</a>
@endsection
