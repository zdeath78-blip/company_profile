<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class UMenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $menus = Menu::with('category')
            ->where('status', 'tersedia');

        // filter kategori (opsional)
        if ($request->category_id) {
            $menus->where('category_id', $request->category_id);
        }

        $menus = $menus->get();

        return view('user.menu.index', compact('menus', 'categories'));
    }
}