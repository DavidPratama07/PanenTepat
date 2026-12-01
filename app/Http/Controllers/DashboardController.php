<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Models\Vegetable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan dasbor monitoring kesehatan tanaman pengguna.
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();

        // 4 KPI Stats utama
        $totalScans = Diagnosis::where('user_id', $userId)->count();
        $sakitCount = Diagnosis::where('user_id', $userId)->where('recovery_status', 'sakit')->count();
        $dalamPerawatanCount = Diagnosis::where('user_id', $userId)->where('recovery_status', 'dalam_perawatan')->count();
        $sembuhCount = Diagnosis::where('user_id', $userId)->where('recovery_status', 'sembuh')->count();

        // Riwayat scan terbaru
        $recentDiagnoses = Diagnosis::with(['vegetable', 'disease'])
            ->where('user_id', $userId)
            ->latest()
            ->take(6)
            ->get();

        // Daftar 5 komoditas sayuran beserta total scan pengguna per komoditas
        $vegetables = Vegetable::withCount([
            'diagnoses' => function ($query) use ($userId) {
                $query->where('user_id', $userId);
            },
        ])->get();

        return view('dashboard', compact(
            'totalScans',
            'sakitCount',
            'dalamPerawatanCount',
            'sembuhCount',
            'recentDiagnoses',
            'vegetables'
        ));
    }
}
