<?php

namespace Modules\Peminjaman\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Peminjaman\Http\Requests\PeminjamanRequest;
use Modules\Peminjaman\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function index()
    {
        return view('peminjaman::index');
    }

    public function data()
    {
        return response()->json(Peminjaman::latest()->get());
    }

    public function store(PeminjamanRequest $request)
    {
        $data = $request->safe()->except('bukti');

        if ($request->hasFile('bukti')) {
            $data['bukti_path'] = $request->file('bukti')->store('bukti', 'public');
        }

        $peminjaman = Peminjaman::create($data);

        return response()->json([
            'message' => 'Data peminjaman berhasil ditambahkan.',
            'data' => $peminjaman,
        ], 201);
    }

    public function show(Peminjaman $peminjaman)
    {
        return response()->json($peminjaman);
    }

    public function update(PeminjamanRequest $request, Peminjaman $peminjaman)
    {
        $data = $request->safe()->except('bukti');

        if ($request->hasFile('bukti')) {
            // hapus berkas lama saat diganti
            if ($peminjaman->bukti_path) {
                Storage::disk('public')->delete($peminjaman->bukti_path);
            }
            $data['bukti_path'] = $request->file('bukti')->store('bukti', 'public');
        }

        $peminjaman->update($data);

        return response()->json([
            'message' => 'Data peminjaman berhasil diperbarui.',
            'data' => $peminjaman->fresh(),
        ]);
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // berkas ikut terhapus dari storage
        if ($peminjaman->bukti_path) {
            Storage::disk('public')->delete($peminjaman->bukti_path);
        }

        $peminjaman->delete();

        return response()->json(['message' => 'Data peminjaman berhasil dihapus.']);
    }
}
