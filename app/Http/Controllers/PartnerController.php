<?php

namespace App\Http\Controllers;

use App\Models\Partner; // <-- Impor Model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- Impor Storage untuk file

class PartnerController extends Controller
{
    /**
     * Tampilkan daftar semua Pemasok.
     */
    public function index()
    {
        $partners = Partner::latest()->get();
        return view('partners.index', [
            'partners' => $partners
        ]);
    }

    /**
     * Tampilkan form untuk membuat Pemasok baru.
     */
    public function create()
    {
        return view('partners.create');
    }

    /**
     * Simpan Pemasok baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'npwp_file_url' => 'nullable|file|mimes:pdf,jpg,png|max:2048', // Max 2MB
            'siup_nib_file_url' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        // 2. Siapkan data (ambil semua kecuali file)
        $data = $request->except(['npwp_file_url', 'siup_nib_file_url']);

        // 3. Proses Upload File NPWP (jika ada)
        if ($request->hasFile('npwp_file_url')) {
            $path = $request->file('npwp_file_url')->store('partner_docs', 'public');
            $data['npwp_file_url'] = Storage::url($path);
        }

        // 4. Proses Upload File SIUP (jika ada)
        if ($request->hasFile('siup_nib_file_url')) {
            $path = $request->file('siup_nib_file_url')->store('partner_docs', 'public');
            $data['siup_nib_file_url'] = Storage::url($path);
        }

        // 5. Simpan ke Database
        Partner::create($data);

        return redirect()->route('partners.index')->with('success', 'Pemasok berhasil dibuat.');
    }

    /**
     * Tampilkan detail satu Pemasok.
     */
    public function show(Partner $partner)
    {
        return view('partners.show', [
            'partner' => $partner
        ]);
    }

    /**
     * Tampilkan form untuk mengedit Pemasok.
     */
    public function edit(Partner $partner)
    {
        return view('partners.edit', [
            'partner' => $partner
        ]);
    }

    /**
     * Update Pemasok yang ada di database.
     */
    public function update(Request $request, Partner $partner)
    {
        // Validasi (mirip store)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'npwp_file_url' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'siup_nib_file_url' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $data = $request->except(['npwp_file_url', 'siup_nib_file_url']);

        // Proses Update File NPWP
        if ($request->hasFile('npwp_file_url')) {
            // Hapus file lama (jika ada)
            if ($partner->npwp_file_url) {
                $oldPath = str_replace('/storage/', '', parse_url($partner->npwp_file_url, PHP_URL_PATH));
                Storage::disk('public')->delete($oldPath);
            }
            // Simpan file baru
            $path = $request->file('npwp_file_url')->store('partner_docs', 'public');
            $data['npwp_file_url'] = Storage::url($path);
        }

        // Proses Update File SIUP
        if ($request->hasFile('siup_nib_file_url')) {
            if ($partner->siup_nib_file_url) {
                $oldPath = str_replace('/storage/', '', parse_url($partner->siup_nib_file_url, PHP_URL_PATH));
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('siup_nib_file_url')->store('partner_docs', 'public');
            $data['siup_nib_file_url'] = Storage::url($path);
        }

        // Update database
        $partner->update($data);

        return redirect()->route('partners.show', $partner->id)->with('success', 'Pemasok berhasil diperbarui.');
    }

    /**
     * Hapus Pemasok dari database.
     */
    public function destroy(Partner $partner)
    {
        // Hapus file-file terkait
        if ($partner->npwp_file_url) {
            $oldPath = str_replace('/storage/', '', parse_url($partner->npwp_file_url, PHP_URL_PATH));
            Storage::disk('public')->delete($oldPath);
        }
        if ($partner->siup_nib_file_url) {
            $oldPath = str_replace('/storage/', '', parse_url($partner->siup_nib_file_url, PHP_URL_PATH));
            Storage::disk('public')->delete($oldPath);
        }

        // Hapus data dari database
        $partner->delete();

        return redirect()->route('partners.index')->with('success', 'Pemasok berhasil dihapus.');
    }
}