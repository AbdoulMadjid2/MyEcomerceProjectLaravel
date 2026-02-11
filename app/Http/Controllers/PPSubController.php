<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Category;

class PPSubController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'sub_name' =>  'required|string|max:55|min:3',
            'category_id' =>  'required|exists:categories,id',
        ]);
        SubCategory::create([
            'sub_name' =>  $request->sub_name,
            'category_id' =>  $request->category_id,
        ]);
        return redirect()->route('subcategory.manage')->with('success', 'Sub Category created successfully.');
    }
    public function edit($id){
        $subcategory = SubCategory::find($id);
        $categories = Category::all();
        return view('admin.sub_category.edit', compact('subcategory', 'categories'));
    }
    public function update(Request $request, $id){
        $request->validate([
            'sub_name' =>  'required|string|max:55|min:3',
            'category_id' =>  'required|exists:categories,id',
        ]);
        $subcategory = SubCategory::findOrFail($id);
        $subcategory->update([
            'sub_name' =>  $request->sub_name,
            'category_id' =>  $request->category_id,
        ]);
        return redirect()->route('subcategory.manage')->with('success', 'Sub Category updated successfully.');
    }
    public function destroy($id){
        $subcategory = SubCategory::findOrFail($id);
        $subcategory->delete();
        return redirect()->route('subcategory.manage')->with('success', 'Sub Category deleted successfully.');
    }
}
