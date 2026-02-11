<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DefaultAttribut;

class ProductAttributController extends Controller
{
     public function index()
    {
        return view('admin.product_attribute.create');
    }
    public function manage()
    {
        $attributes = DefaultAttribut::all();
        return view('admin.product_attribute.manage', compact('attributes'));
    }

    public function attributeCreate()
    {
        return view('admin.product_attribute.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'attribut_name' => 'required|string|max:100|min:1',
        ]);

        DefaultAttribut::create([
            'attribut_name' => $request->attribut_name,
        ]);

        return redirect()->route('defaultattribute.manage')->with('success', 'Attribut created successfully.');
    }

    public function edit($id)
    {
        $attribute = DefaultAttribut::findOrFail($id);
        return view('admin.product_attribute.edite', compact('attribute'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'attribut_name' => 'required|string|max:100|min:1',
        ]);

        $attribute = DefaultAttribut::findOrFail($id);
        $attribute->update([
            'attribut_name' => $request->attribut_name,
        ]);

        return redirect()->route('defaultattribute.manage')->with('success', 'Attribut updated successfully.');
    }
     public function destroy($id)
    {        $attribute = DefaultAttribut::findOrFail($id);
        $attribute->delete();
        return redirect()->route('defaultattribute.manage')->with('success', 'Attribut deleted successfully.');
    }
}
