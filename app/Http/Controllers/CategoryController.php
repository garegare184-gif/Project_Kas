<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    public function create(){
        return view('admin.category.create');
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'amount'=>'required|numeric'
        ]);

        Category::create([
            'name'=>$request->name,
            'amount'=>$request->amount
        ]);

        return redirect()->route('category.index')->with('success','Kategori berhasil ditambahkan');
    }

    public function edit($id){
        $category = Category::findOrFail($id);
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'name'=>'required',
            'amount'=>'required|numeric'
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'amount' => $request->amount
        ]);

        return redirect()->route('category.index')->with('success','Kategori berhasil diupdate');
    }

    public function destroy($id){
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('category.index')->with('success','Kategori berhasil dihapus');
    }
}
