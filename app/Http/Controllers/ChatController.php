<?php

namespace App\Http\Controllers;

use App\Models\AiChatMessage;
use App\Models\AiChatSession;
use App\Services\PlantChatAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChatController extends Controller
{
    /**
     * Tampilkan halaman Chat AI beserta daftar riwayat percakapan pengguna.
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();

        $sessions = AiChatSession::where('user_id', $userId)
            ->withCount('messages')
            ->latest('updated_at')
            ->get();

        $activeSession = null;

        if (! $request->boolean('new')) {
            if ($request->filled('session')) {
                $requested = AiChatSession::findOrFail($request->integer('session'));
                if ($requested->user_id !== $userId) {
                    abort(403, 'Anda tidak berhak mengakses riwayat chat pengguna lain.');
                }
                $activeSession = $requested->load('messages');
            } elseif ($sessions->isNotEmpty()) {
                $activeSession = $sessions->first()->load('messages');
            }
        }

        return view('chat.index', compact('sessions', 'activeSession'));
    }

    /**
     * Kirim pesan ke Asisten AI dan simpan ke riwayat percakapan.
     */
    public function send(Request $request, PlantChatAiService $chatService): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:2000'],
            'session_id' => ['nullable', 'integer'],
        ], [
            'message.required' => 'Pesan pertanyaan tidak boleh kosong.',
            'message.min' => 'Pesan minimal 2 karakter.',
            'message.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        $userId = Auth::id();
        $session = null;

        if (! empty($validated['session_id'])) {
            $session = AiChatSession::findOrFail($validated['session_id']);
            if ($session->user_id !== $userId) {
                abort(403, 'Anda tidak berhak mengirim pesan pada sesi chat ini.');
            }
        } else {
            $session = AiChatSession::create([
                'user_id' => $userId,
                'title' => Str::limit(trim($validated['message']), 60),
            ]);
        }

        $history = $session->messages()->get();

        $userMessage = AiChatMessage::create([
            'session_id' => $session->id,
            'role' => 'user',
            'content' => trim($validated['message']),
        ]);

        $aiReplyText = $chatService->reply($history, $userMessage->content);

        $assistantMessage = AiChatMessage::create([
            'session_id' => $session->id,
            'role' => 'assistant',
            'content' => $aiReplyText,
        ]);

        $session->touch();

        if ($request->expectsJson()) {
            return response()->json([
                'session_id' => $session->id,
                'session_title' => $session->title,
                'user_message' => $userMessage,
                'assistant_message' => $assistantMessage,
            ]);
        }

        return redirect()->route('chat.index', ['session' => $session->id]);
    }

    /**
     * Hapus satu sesi riwayat chat AI milik pengguna.
     */
    public function destroy(AiChatSession $session): RedirectResponse
    {
        if ($session->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus riwayat chat ini.');
        }

        $session->delete();

        return redirect()->route('chat.index', ['new' => 1])
            ->with('success', 'Riwayat percakapan AI berhasil dihapus.');
    }

    /**
     * Hapus seluruh riwayat chat AI milik pengguna yang sedang login.
     */
    public function clearAll(): RedirectResponse
    {
        AiChatSession::where('user_id', Auth::id())->delete();

        return redirect()->route('chat.index', ['new' => 1])
            ->with('success', 'Seluruh riwayat chat AI Anda berhasil dibersihkan.');
    }
}
