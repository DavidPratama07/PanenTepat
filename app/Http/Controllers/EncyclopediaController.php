<?php

namespace App\Http\Controllers;

use App\Models\Disease;
use App\Models\Vegetable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EncyclopediaController extends Controller
{
    /**
     * Tampilkan ensiklopedia hama & penyakit 5 tanaman sayur.
     */
    public function index(Request $request): View
    {
        $query = Disease::with('vegetable');

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('name', 'LIKE', "%{$keyword}%")
                    ->orWhere('symptoms', 'LIKE', "%{$keyword}%")
                    ->orWhere('organic_treatment', 'LIKE', "%{$keyword}%")
                    ->orWhere('chemical_treatment', 'LIKE', "%{$keyword}%")
                    ->orWhere('prevention', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('vegetable', function ($vQuery) use ($keyword) {
                        $vQuery->where('name', 'LIKE', "%{$keyword}%")
                            ->orWhere('scientific_name', 'LIKE', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('vegetable_id')) {
            $query->where('vegetable_id', $request->vegetable_id);
        }

        if ($request->filled('pathogen_type')) {
            $query->where('pathogen_type', $request->pathogen_type);
        }

        $diseases = $query->orderBy('vegetable_id')->orderBy('name')->paginate(9)->withQueryString();
        $vegetables = Vegetable::orderBy('name')->get();

        return view('encyclopedia.index', compact('diseases', 'vegetables'));
    }

    /**
     * Tampilkan detail penyakit tanaman, penanganan organik & kimiawi.
     */
    public function show(Disease $disease): View
    {
        $disease->load('vegetable');

        // Penyakit lain pada sayuran yang sama
        $relatedDiseases = Disease::where('vegetable_id', $disease->vegetable_id)
            ->where('id', '!=', $disease->id)
            ->take(3)
            ->get();

        return view('encyclopedia.show', compact('disease', 'relatedDiseases'));
    }
}
