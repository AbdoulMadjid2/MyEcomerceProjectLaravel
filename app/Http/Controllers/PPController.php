<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class PPController extends Controller
{
    public function store(Request $request){
       $categ = $request->validate([
            'category_name'=>'required'
       ]);

       Category::Create($categ);
       return redirect()->back()->with('success', 'catégorie ajoutée avec succès');
    }

    public function edit($id){
        $cate = Category::find($id);
        return view('admin.category.edit', compact('cate'));
    }
    public function update(Request $request, $id){
        $selectCat= Category::find($id);
        $validate = $request->validate([
            'category_name'=>'required'
        ]);
        $selectCat->update($validate);
        return redirect()->back()->with('success', 'catégorie modifiée avec succès');
    }
    public function destroy($id)
    {
        $deleteCat = Category::find($id);
        $deleteCat->delete();
        return redirect()->back()->with('success', 'catégorie supprimée avec succès');
    }
}
