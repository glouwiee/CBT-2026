<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Category;
use App\Models\LanguageLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $levels = LanguageLevel::all();

        $query = Material::with(['category', 'level']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('level_id')) {
            $query->where('level_id', $request->level_id);
        }

        $materials = $query->latest()->get();

        return view('guru.materi', compact(
            'materials',
            'categories',
            'levels'
        ));
    }

    public function create()
    {
        $categories = Category::all();
        $levels = LanguageLevel::all();

        return view('guru.materials.create', compact('categories', 'levels'));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'level_id' => 'required|exists:language_levels,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            //mimes cek isi file, extension cek nama file
            'file' => 'required|file|mimes:pdf,doc,docx|extensions:pdf,doc,docx|max:10240',
        ]);

        $filePath = $request->file('file')->store('materials', 'public');

        if (!$filePath) {
            return back()->withInput()->withErrors([
                'file' => 'Gagal menyimpan file materi.',
            ]);
        }
        //hapus data tertentu
        //trs dihapus krn uda disimpen di storage jadi gaperlu diarray lg
        unset($validateData['file']);
        //catet nama guru yg upload
        $validateData['user_id'] = Auth::id();
        //nambahin alamat file
        $validateData['file_path'] = $filePath;

        Material::create($validateData);

        return redirect()->route('guru.materials.index')
            ->with('success', 'Materi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $material = Material::findOrFail($id);
        $categories = Category::all();
        $levels = LanguageLevel::all();

        return view('guru.materials.edit', compact(
            'material',
            'categories',
            'levels'
        ));
    }

    public function update(Request $request, $id)
    {
        $material = Material::findOrFail($id);

        $validateData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'level_id' => 'required|exists:language_levels,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|extensions:pdf,doc,docx|max:10240',
        ]);

        unset($validateData['file']);
        //oldpath dikirim ke variable
        $oldFilePath = $material->file_path;
        //cek lg guru kirim materi baru ga
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('materials', 'public');

            if (!$filePath) {
                return back()->withInput()->withErrors([
                    'file' => 'Gagal menyimpan file materi baru.',
                ]);
            }
        //simpen materi baru di array
            $validateData['file_path'] = $filePath;
        }

        $material->update($validateData);

        if ($request->hasFile('file') && $oldFilePath) {
            Storage::disk('public')->delete($oldFilePath);
        }

        return redirect()->route('guru.materials.index')
            ->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $material = Material::findOrFail($id);
        $filePath = $material->file_path;

        $material->delete();

        if ($filePath) {
            Storage::disk('public')->delete($filePath);
        }

        return redirect()->route('guru.materials.index')
            ->with('success', 'Materi berhasil dihapus!');
    }
}