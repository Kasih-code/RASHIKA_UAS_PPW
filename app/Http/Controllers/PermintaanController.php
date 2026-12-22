<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Permintaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Permintaan::with(['user', 'jenisSurat'])->latest();

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return view('permintaans.index', ['permintaans' => $query->get()]);
    }

    public function create(): View
    {
        return view('permintaans.create', [
            'jenisSurats' => JenisSurat::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_surat_id' => ['required', 'integer', 'exists:jenis_surats,id'],
            'catatan' => ['required', 'string', 'max:200'],
        ]);

        $request->user()->permintaans()->create($validated);

        return redirect()->route('permintaan.index')->with('status', 'Permintaan berhasil diajukan.');
    }

    public function show(Request $request, Permintaan $permintaan): View
    {
        abort_unless(
            $request->user()->role === 'admin' || $permintaan->user_id === $request->user()->id,
            404,
        );

        return view('permintaans.show', [
            'permintaan' => $permintaan->load(['user', 'jenisSurat']),
        ]);
    }

    public function cancel(Request $request, Permintaan $permintaan): RedirectResponse
    {
        abort_unless($permintaan->user_id === $request->user()->id, 404);

        $updated = Permintaan::query()
            ->whereKey($permintaan->id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan', 'updated_at' => now()]);

        abort_if($updated !== 1, 409, 'Permintaan ini sudah tidak dapat dibatalkan.');

        return redirect()->route('permintaan.index')->with('status', 'Permintaan berhasil dibatalkan.');
    }

    public function decide(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan_admin' => ['required', 'string', 'max:200'],
        ]);

        $updated = DB::table('permintaans')
            ->where('id', $permintaan->id)
            ->where('status', 'menunggu')
            ->update([
                'status' => $validated['status'],
                'catatan_admin' => $validated['catatan_admin'],
                'updated_at' => now(),
            ]);

        abort_if($updated !== 1, 409, 'Permintaan ini sudah diputuskan.');

        return redirect()->route('permintaan.index')->with('status', 'Keputusan admin berhasil disimpan.');
    }
}
