<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Models\Disease;
use App\Models\Vegetable;
use App\Services\PlantDiseaseVisionService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DiagnosisController extends Controller
{
    /**
     * Tampilkan riwayat diagnosa tanaman milik pengguna saat ini.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Diagnosis::with(['vegetable', 'disease'])
            ->where('user_id', $user->id);

        if ($request->filled('vegetable_id')) {
            $query->where('vegetable_id', $request->vegetable_id);
        }

        if ($request->filled('recovery_status')) {
            $query->where('recovery_status', $request->recovery_status);
        }

        if ($request->filled('status')) {
            if ($request->status === 'healthy') {
                $query->where('is_healthy', true);
            } elseif ($request->status === 'diseased') {
                $query->where('is_healthy', false);
            }
        }

        $diagnoses = $query->latest()->paginate(9)->withQueryString();
        $vegetables = Vegetable::orderBy('name')->get();

        return view('diagnoses.index', compact('diagnoses', 'vegetables'));
    }

    /**
     * Formulir pemindaian / unggah foto tanaman sayur.
     */
    public function create(): View
    {
        $vegetables = Vegetable::orderBy('name')->get();

        return view('diagnoses.create', compact('vegetables'));
    }

    /**
     * Proses analisis foto menggunakan Google Gemini Vision.
     */
    public function store(Request $request, PlantDiseaseVisionService $visionService): RedirectResponse
    {
        $request->validate([
            'vegetable_id' => ['required', 'exists:vegetables,id'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // Maksimal 5 MB
            'plant_block_name' => ['nullable', 'string', 'max:100'],
        ], [
            'vegetable_id.required' => 'Pilih jenis sayuran yang akan dipindai.',
            'vegetable_id.exists' => 'Jenis sayuran yang dipilih tidak valid.',
            'image.required' => 'Foto tanaman wajib diunggah.',
            'image.image' => 'Berkas yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran berkas gambar maksimal 5 MB.',
            'plant_block_name.max' => 'Nama blok tanaman maksimal 100 karakter.',
        ]);

        $vegetable = Vegetable::findOrFail($request->vegetable_id);

        // Simpan gambar ke folder scans di disk public
        $imagePath = $request->file('image')->store('scans', 'public');

        try {
            // Analisis visual dengan AI Gemini
            $analysis = $visionService->analyze($imagePath, $vegetable);
        } catch (Exception $e) {
            // Hapus gambar yang sudah diunggah
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            // Tangani penolakan foto bukan tanaman secara khusus
            $message = $e->getMessage();
            if (str_starts_with($message, 'BUKAN_TANAMAN:')) {
                $reason = str_replace('BUKAN_TANAMAN:', '', $message);
                return back()
                    ->withInput()
                    ->with('error', '🌿 Foto ditolak: ' . $reason . ' Pastikan foto yang diunggah adalah foto tanaman sayuran, bukan foto orang, hewan, atau benda lain.');
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal memproses diagnosis: ' . $message);
        }

        // Cari penyakit terkait di database (jika tanaman tidak sehat)
        $matchedDisease = null;
        if (! $analysis['is_healthy']) {
            $diseases = Disease::where('vegetable_id', $vegetable->id)->get();
            $detectedLower = mb_strtolower($analysis['disease_name']);

            foreach ($diseases as $disease) {
                $diseaseLower = mb_strtolower($disease->name);
                // Cek kesamaan nama atau substring
                if (
                    str_contains($detectedLower, $diseaseLower) ||
                    str_contains($diseaseLower, $detectedLower) ||
                    similar_text($detectedLower, $diseaseLower, $percent) && $percent > 60
                ) {
                    $matchedDisease = $disease;
                    break;
                }
            }
        }

        $imageData = $this->encodeImageForStorage($imagePath);

        $diagnosis = Diagnosis::create([
            'user_id' => Auth::id(),
            'vegetable_id' => $vegetable->id,
            'disease_id' => $matchedDisease?->id,
            'detected_disease_name' => $analysis['disease_name'],
            'is_healthy' => $analysis['is_healthy'],
            'confidence_score' => $analysis['confidence_score'],
            'image_path' => $imagePath,
            'image_data' => $imageData,
            'plant_block_name' => $request->plant_block_name,
            'recovery_status' => $analysis['is_healthy'] ? 'sembuh' : 'sakit',
            'ai_raw_recommendation' => $analysis,
            'notes' => null,
        ]);

        return redirect()->route('diagnoses.show', $diagnosis)
            ->with('success', 'Diagnosis tanaman berhasil diproses oleh Google Gemini AI!');
    }

    /**
     * Tampilkan detail hasil diagnosis.
     */
    public function show(Diagnosis $diagnosis): View
    {
        $user = Auth::user();

        // Pastikan pengguna hanya dapat melihat diagnosis miliknya, kecuali Pakar/Admin
        if ($diagnosis->user_id !== $user->id && ! $user->isPakar() && ! $user->isAdmin()) {
            abort(403, 'Akses ditolak. Anda hanya diperbolehkan melihat diagnosis Anda sendiri.');
        }

        $diagnosis->load(['vegetable', 'disease', 'user']);

        return view('diagnoses.show', compact('diagnosis'));
    }

    /**
     * Perbarui status pemulihan dan catatan perkembangan tanaman.
     */
    public function update(Request $request, Diagnosis $diagnosis): RedirectResponse
    {
        $user = Auth::user();

        // Hanya pemilik diagnosis atau admin yang boleh memperbarui status
        if ($diagnosis->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403, 'Akses ditolak. Anda tidak berhak mengubah diagnosis ini.');
        }

        $validated = $request->validate([
            'recovery_status' => ['required', 'in:sakit,dalam_perawatan,sembuh'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ], [
            'recovery_status.required' => 'Status pemulihan wajib ditentukan.',
            'recovery_status.in' => 'Status pemulihan tidak valid.',
            'notes.max' => 'Catatan perkembangan maksimal 3000 karakter.',
        ]);

        $diagnosis->update([
            'recovery_status' => $validated['recovery_status'],
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('diagnoses.show', $diagnosis)
            ->with('success', 'Status pemulihan tanaman dan catatan berhasil diperbarui.');
    }

    /**
     * Hapus riwayat diagnosis beserta foto scan-nya dari server.
     */
    public function destroy(Diagnosis $diagnosis): RedirectResponse
    {
        $user = Auth::user();

        // Hanya pemilik diagnosis atau admin yang boleh menghapus
        if ($diagnosis->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403, 'Akses ditolak. Anda tidak berhak menghapus diagnosis ini.');
        }

        // Hapus berkas foto dari storage jika ada
        if ($diagnosis->image_path && Storage::disk('public')->exists($diagnosis->image_path)) {
            Storage::disk('public')->delete($diagnosis->image_path);
        }

        // Hapus rekaman dari database
        $diagnosis->delete();

        return redirect()->route('diagnoses.index')
            ->with('success', '🗑️ Riwayat diagnosis berhasil dihapus.');
    }

    /**
     * Sajikan foto hasil scan dari database atau disk public.
     */
    public function image(Diagnosis $diagnosis)
    {
        $user = Auth::user();
        $isAllowed = $diagnosis->user_id === $user->id
            || $user->isPakar()
            || $user->isAdmin()
            || $diagnosis->forumPosts()->exists();

        if (! $isAllowed) {
            abort(403, 'Akses ditolak.');
        }

        if (! empty($diagnosis->image_data) && preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/', $diagnosis->image_data, $matches)) {
            $binary = base64_decode($matches[2], true);
            if ($binary !== false) {
                return response($binary, 200, [
                    'Content-Type' => $matches[1],
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        }

        if ($diagnosis->image_path && Storage::disk('public')->exists($diagnosis->image_path)) {
            return Storage::disk('public')->response($diagnosis->image_path);
        }

        abort(404, 'Foto hasil scan tidak ditemukan.');
    }

    /**
     * Kompres dan ubah gambar menjadi data URI base64 agar tersimpan permanen di database.
     */
    private function encodeImageForStorage(string $imagePath): ?string
    {
        $disk = Storage::disk('public');
        if (! $disk->exists($imagePath)) {
            return null;
        }

        $raw = $disk->get($imagePath);
        if ($raw === '' || $raw === null) {
            return null;
        }

        if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
            $img = @imagecreatefromstring($raw);
            if ($img !== false) {
                $origW = imagesx($img);
                $origH = imagesy($img);
                $maxDim = 800;

                if ($origW > $maxDim || $origH > $maxDim) {
                    $scale = min($maxDim / $origW, $maxDim / $origH);
                    $newW = max(1, (int) round($origW * $scale));
                    $newH = max(1, (int) round($origH * $scale));
                    $resized = imagecreatetruecolor($newW, $newH);
                    imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                    imagedestroy($img);
                    $img = $resized;
                }

                ob_start();
                imagejpeg($img, null, 75);
                $compressed = ob_get_clean();
                imagedestroy($img);

                if (is_string($compressed) && $compressed !== '') {
                    return 'data:image/jpeg;base64,'.base64_encode($compressed);
                }
            }
        }

        $mime = $disk->mimeType($imagePath) ?: 'image/jpeg';

        return 'data:'.$mime.';base64,'.base64_encode($raw);
    }
}
