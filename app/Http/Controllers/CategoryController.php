<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Rodo visų kategorijų sąrašą
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // Rodo formą naujai kategorijai
    public function create()
    {
        return view('categories.create');
    }

    // Išsaugo naują kategoriją
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required'
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index');
    }

    // Rodo redagavimo formą
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    // Atnaujina kategoriją
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required'
        ]);

        $category = Category::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('categories.index');
    }

    // Ištrina kategoriją
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index');
    }
}
