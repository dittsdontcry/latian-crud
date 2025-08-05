<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    
    public function index()
    {
        $datas = Category::all();

        return view('dashboard.categories.index', compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ], [
            'name.required' => 'Nama harus diisi'
        ]);

        Category::query()->create($request->all());

        return to_route('categories.index')->with('success', 'Berhasil tambah kategori');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Placeholder method
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Category::query()->findOrFail($id);

        return view('dashboard.categories.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required'
        ], [
            'name.required' => 'Nama harus diisi'
        ]);

        Category::query()->findOrFail($id)->update($request->all());

        return to_route('categories.index')->with('success', 'Berhasil update kategori');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Category::query()->findOrFail($id)->delete();

        return to_route('categories.index')->with('success', 'Berhasil hapus kategori');
    }
}
