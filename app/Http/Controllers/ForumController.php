<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\Vegetable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ForumController extends Controller
{
    /**
     * Tampilkan linimasa forum diskusi tani.
     */
    public function index(Request $request): View
    {
        $query = ForumPost::with(['user', 'vegetable', 'diagnosis'])
            ->withCount('comments');

        if ($request->filled('vegetable_id')) {
            $query->where('vegetable_id', $request->vegetable_id);
        }

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('content', 'LIKE', "%{$keyword}%");
            });
        }

        $posts = $query->latest()->paginate(10)->withQueryString();
        $vegetables = Vegetable::orderBy('name')->get();

        return view('forum.index', compact('posts', 'vegetables'));
    }

    /**
     * Formulir pembuatan diskusi tani baru.
     */
    public function create(Request $request): View
    {
        $user = Auth::user();
        $vegetables = Vegetable::orderBy('name')->get();

        // Riwayat diagnosis milik pengguna untuk opsi lampiran
        $userDiagnoses = Diagnosis::where('user_id', $user->id)
            ->with('vegetable')
            ->latest()
            ->take(15)
            ->get();

        $selectedDiagnosisId = $request->query('diagnosis_id');

        return view('forum.create', compact('vegetables', 'userDiagnoses', 'selectedDiagnosisId'));
    }

    /**
     * Simpan diskusi baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'vegetable_id' => ['required', 'exists:vegetables,id'],
            'diagnosis_id' => ['nullable', 'exists:diagnoses,id'],
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'content' => ['required', 'string', 'min:15', 'max:6000'],
        ], [
            'vegetable_id.required' => 'Pilih komoditas sayuran yang relevan.',
            'vegetable_id.exists' => 'Sayuran yang dipilih tidak valid.',
            'diagnosis_id.exists' => 'Data diagnosis yang dilampirkan tidak ditemukan.',
            'title.required' => 'Judul diskusi wajib diisi.',
            'title.min' => 'Judul diskusi minimal 5 karakter.',
            'content.required' => 'Uraian pertanyaan atau kendala wajib diisi.',
            'content.min' => 'Uraian pertanyaan minimal 15 karakter.',
        ]);

        // Jika melampirkan diagnosis, pastikan diagnosis tersebut adalah milik pengguna
        if (! empty($validated['diagnosis_id'])) {
            $diagnosis = Diagnosis::where('id', $validated['diagnosis_id'])
                ->where('user_id', $user->id)
                ->first();

            if (! $diagnosis) {
                return back()->withInput()->with('error', 'Anda hanya dapat melampirkan hasil scan diagnosis milik Anda sendiri.');
            }
        }

        $post = ForumPost::create([
            'user_id' => $user->id,
            'vegetable_id' => $validated['vegetable_id'],
            'diagnosis_id' => $validated['diagnosis_id'] ?? null,
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return redirect()->route('forum.show', $post)
            ->with('success', 'Topik diskusi berhasil diterbitkan ke forum petani.');
    }

    /**
     * Tampilkan detail topik diskusi dan komentar.
     */
    public function show(ForumPost $post): View
    {
        $post->load([
            'user',
            'vegetable',
            'diagnosis.disease',
            'comments.user',
        ]);

        return view('forum.show', compact('post'));
    }

    /**
     * Tambahkan tanggapan / saran penanganan ke diskusi.
     */
    public function storeComment(Request $request, ForumPost $post): RedirectResponse
    {
        $request->validate([
            'comment' => ['required', 'string', 'min:3', 'max:4000'],
        ], [
            'comment.required' => 'Komentar tidak boleh kosong.',
            'comment.min' => 'Komentar minimal 3 karakter.',
            'comment.max' => 'Komentar maksimal 4000 karakter.',
        ]);

        $post->comments()->create([
            'user_id' => Auth::id(),
            'comment' => $request->comment,
            'is_verified_solution' => false,
        ]);

        return redirect()->route('forum.show', $post)
            ->with('success', 'Tanggapan Anda berhasil dikirim.');
    }

    /**
     * Tandai atau batalkan tanda solusi terverifikasi (khusus Pakar atau Admin).
     */
    public function markSolution(Request $request, ForumComment $comment): RedirectResponse
    {
        $user = Auth::user();

        if (! $user->isPakar() && ! $user->isAdmin()) {
            abort(403, 'Hanya pakar pertanian atau administrator yang dapat memverifikasi solusi.');
        }

        // Toggle status solusi terverifikasi
        $newStatus = ! $comment->is_verified_solution;

        // Jika ditandai true, kita bisa melepaskan status solusi terverifikasi lain di pos yang sama
        if ($newStatus) {
            ForumComment::where('post_id', $comment->post_id)->update(['is_verified_solution' => false]);
        }

        $comment->update(['is_verified_solution' => $newStatus]);

        $message = $newStatus
            ? 'Komentar ini telah ditandai sebagai Solusi Terverifikasi Pakar.'
            : 'Tanda Solusi Terverifikasi berhasil dicabut.';

        return redirect()->route('forum.show', $comment->post_id)
            ->with('success', $message);
    }
}
