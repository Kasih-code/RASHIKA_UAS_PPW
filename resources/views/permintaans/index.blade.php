@extends('layouts.app')

@section('title', 'Daftar Permintaan')

@section('content')
    <h2>{{ auth()->user()->role === 'admin' ? 'Semua Permintaan' : 'Permintaan Saya' }}</h2>

    @if ($permintaans->isEmpty())
        <p>Belum ada permintaan.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    @if (auth()->user()->role === 'admin')
                        <th>Pemohon</th>
                    @endif
                    <th>Jenis surat</th>
                    <th>Catatan pemohon</th>
                    <th>Status</th>
                    <th>Catatan admin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($permintaans as $permintaan)
                    <tr>
                        <td><a href="{{ route('permintaan.show', $permintaan) }}">{{ $permintaan->kode }}</a></td>
                        @if (auth()->user()->role === 'admin')
                            <td>{{ $permintaan->user->name }}</td>
                        @endif
                        <td>{{ $permintaan->jenisSurat->nama }}</td>
                        <td>{{ $permintaan->catatan }}</td>
                        <td>{{ $permintaan->status }}</td>
                        <td>{{ $permintaan->catatan_admin }}</td>
                        <td>
                            @if (auth()->user()->role === 'admin' && $permintaan->status === 'menunggu')
                                <form method="POST" action="{{ route('permintaan.decide', $permintaan) }}">
                                    @csrf
                                    <label for="status-{{ $permintaan->id }}">Putusan</label>
                                    <select id="status-{{ $permintaan->id }}" name="status" required>
                                        <option value="disetujui">Setujui</option>
                                        <option value="ditolak">Tolak</option>
                                    </select>
                                    <label for="catatan-admin-{{ $permintaan->id }}">Catatan keputusan</label>
                                    <input id="catatan-admin-{{ $permintaan->id }}" name="catatan_admin" maxlength="200" required>
                                    <button type="submit">Simpan putusan</button>
                                </form>
                            @elseif (auth()->user()->role === 'pemohon' && $permintaan->status === 'menunggu')
                                <form method="POST" action="{{ route('permintaan.cancel', $permintaan) }}">
                                    @csrf
                                    <button type="submit">Batalkan</button>
                                </form>
                            @else
                                <span>-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
