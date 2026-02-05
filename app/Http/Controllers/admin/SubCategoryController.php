<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Category;

class SubCategoryController extends Controller
{
     public function index()
    {
       $category =Category::all();
        return view('admin.sub_category.create', compact('category'));
    }

    public function manage()
    {
        $subcategories = SubCategory::all();
        return view('admin.sub_category.manage', compact('subcategories'));
    }
}
