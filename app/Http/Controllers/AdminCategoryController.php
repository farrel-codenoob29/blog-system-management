<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Validation\Rule;


class AdminCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.categories.index', [
            'categories' => Category::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $colors = [
            'red' => 'Merah',
            'green' => 'Hijau',
            'blue' => 'Biru',
            'yellow' => 'Kuning',
            'purple' => 'Ungu',
            'pink' => 'Pink',
            'indigo' => 'Indigo',
            'teal' => 'Teal',
            'orange' => 'Oranye',
            'rose' => 'Rose',
        ];
        return view('dashboard.categories.create', compact('colors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $availableColors = ['red', 'green', 'blue', 'yellow', 'purple', 'pink', 'indigo', 'teal', 'orange', 'rose'];

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:categories',
            'color' => ['required', Rule::in($availableColors)],
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'color' => $request->color,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $colors = [
            'red' => 'Merah',
            'green' => 'Hijau',
            'blue' => 'Biru',
            'yellow' => 'Kuning',
            'purple' => 'Ungu',
            'pink' => 'Pink',
            'indigo' => 'Indigo',
            'teal' => 'Teal',
            'orange' => 'Oranye',
            'rose' => 'Rose',
        ];

        return view('dashboard.categories.edit', compact('category', 'colors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {

        $availableColors = ['red', 'green', 'blue', 'yellow', 'purple', 'pink', 'indigo', 'teal', 'orange', 'rose'];

        $request->validate([
            'name' => 'required|max:255',
            'slug' => ['required', Rule::unique('categories', 'slug')->ignore($category->id)],
            'color' => ['required', Rule::in($availableColors)]
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'color' => $request->color,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        Category::destroy($category->id);
        return redirect('/dashboard/categories')->with('success', 'Kategori telah dihapus!');
    }

    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Category::class, 'slug', $request->name);
        return response()->json(['slug' => $slug]);
    }
}
