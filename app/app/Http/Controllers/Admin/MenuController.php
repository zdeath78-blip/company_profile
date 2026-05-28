<?php

namespace App\Http\Controllers\Admin;


use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::with('category')->latest()->get();
        return view('admin.menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.menu.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'nama_menu' => 'required',
            'harga' => 'required',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg'
        ]);

    $data = $request->all();

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('menus', 'public');
    }

    Menu::create($data);

    return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = Menu::findOrFail($id);
        $categories = Category::all();

    return view('admin.menu.edit', compact('menu', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
    $menu = Menu::findOrFail($id);

    $request->validate([
        'category_id' => 'required',
        'nama_menu' => 'required',
        'harga' => 'required',
        'status' => 'required',
        'gambar' => 'nullable|image'
    ]);

    $data = $request->all();

    if ($request->hasFile('gambar')) {
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $data['gambar'] = $request->file('gambar')->store('menus', 'public');
    }

    $menu->update($data);

    return redirect()->route('menu.index')->with('success', 'Menu berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
            $menu = Menu::findOrFail($id);

    if ($menu->gambar) {
        Storage::disk('public')->delete($menu->gambar);
    }

    $menu->delete();

    return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus');
    }
}
