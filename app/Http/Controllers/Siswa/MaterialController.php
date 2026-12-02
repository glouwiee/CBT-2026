<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Category;
use App\Models\LanguageLevel;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $levels = LanguageLevel::all();

        $query = Material::with(['category', 'level']);

        if ($request->filled('search')) {
            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('level_id')) {
            $query->where('level_id', $request->level_id);
        }

        $materials = $query->latest()->get();

        return view('siswa.materi', compact(
            'materials',
            'categories',
            'levels'
        ));
    }
}