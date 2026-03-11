<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\PegawaiLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PegawaiController extends Controller
{
    /**
     * Tampilkan halaman Vue via Inertia
     */
    public function indexWeb()
    {
        return Inertia::render('Pegawai/DaftarPegawai');
    }

    /**
     * Tampilkan daftar pegawai (dengan filter, search, pagination)
     */
    public function index(Request $request)
    {
        $query = Pegawai::with('jabatanRelasi');

        // Filter hidden: default hanya tampilkan yang visible
        if (!$request->boolean('show_hidden')) {
            $query->visible();
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $pegawai = $query->latest()->paginate($request->input('per_page', 10));

        return response()->json([
            'success' => true,
            'data'    => $pegawai,
        ]);
    }

    /**
     * Simpan pegawai baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'      => 'required|string|max:30|unique:pegawai,nip',
            'nama'     => 'required|string|max:100',
            'jabatan'  => 'required|string|max:100',
            'jabatan_id' => 'nullable|exists:jabatan,id',
            'status'   => 'required|in:Aktif,Pensiun,Pindah',
        ]);

        $pegawai = Pegawai::create($validated);

        $this->catatLog($pegawai->id, 'tambah', null, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Data pegawai berhasil ditambahkan.',
            'data'    => $pegawai,
        ], 201);
    }

    /**
     * Detail satu pegawai
     */
    public function show(Pegawai $pegawai)
    {
        return response()->json([
            'success' => true,
            'data'    => $pegawai->load('jabatanRelasi', 'logs.user'),
        ]);
    }

    /**
     * Update data pegawai
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $validated = $request->validate([
            'nip'        => "required|string|max:30|unique:pegawai,nip,{$pegawai->id}",
            'nama'       => 'required|string|max:100',
            'jabatan'    => 'required|string|max:100',
            'jabatan_id' => 'nullable|exists:jabatan,id',
            'status'     => 'required|in:Aktif,Pensiun,Pindah',
        ]);

        $dataLama = $pegawai->only(['nip', 'nama', 'jabatan', 'jabatan_id', 'status']);
        $pegawai->update($validated);

        $this->catatLog($pegawai->id, 'edit', $dataLama, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Data pegawai berhasil diperbarui.',
            'data'    => $pegawai->fresh(),
        ]);
    }

    /**
     * Hapus data pegawai (soft delete)
     */
    public function destroy(Pegawai $pegawai)
    {
        $dataLama = $pegawai->only(['nip', 'nama', 'jabatan', 'status']);

        $pegawai->delete(); // soft delete

        $this->catatLog($pegawai->id, 'hapus', $dataLama, null);

        return response()->json([
            'success' => true,
            'message' => "Data pegawai \"{$pegawai->nama}\" berhasil dihapus.",
        ]);
    }

    /**
     * Toggle sembunyikan / tampilkan data pegawai
     */
    public function toggleHidden(Pegawai $pegawai)
    {
        $statusLama = $pegawai->is_hidden;
        $pegawai->toggleHidden();

        $aksi = $pegawai->is_hidden ? 'hide' : 'restore';
        $this->catatLog($pegawai->id, $aksi, ['is_hidden' => $statusLama], ['is_hidden' => $pegawai->is_hidden]);

        return response()->json([
            'success'   => true,
            'is_hidden' => $pegawai->is_hidden,
            'message'   => $pegawai->is_hidden
                ? "\"{$pegawai->nama}\" berhasil disembunyikan."
                : "\"{$pegawai->nama}\" berhasil ditampilkan kembali.",
        ]);
    }

    /**
     * Restore pegawai yang dihapus (soft delete)
     */
    public function restore($id)
    {
        $pegawai = Pegawai::onlyTrashed()->findOrFail($id);
        $pegawai->restore();

        $this->catatLog($pegawai->id, 'restore', null, $pegawai->only(['nip', 'nama', 'status']));

        return response()->json([
            'success' => true,
            'message' => "Data pegawai \"{$pegawai->nama}\" berhasil dipulihkan.",
        ]);
    }

    /**
     * Hapus permanen (force delete)
     */
    public function forceDelete($id)
    {
        $pegawai = Pegawai::onlyTrashed()->findOrFail($id);
        $pegawai->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Data pegawai dihapus permanen.',
        ]);
    }

    // ========================
    // PRIVATE HELPERS
    // ========================

    private function catatLog(int $pegawaiId, string $aksi, ?array $dataLama, ?array $dataBaru): void
    {
        PegawaiLog::create([
            'pegawai_id' => $pegawaiId,
            'aksi'       => $aksi,
            'data_lama'  => $dataLama,
            'data_baru'  => $dataBaru,
            'user_id'    => Auth::id(),
            'ip_address' => request()->ip(),
        ]);
    }
}