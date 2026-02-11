<?php

namespace App\Http\Controllers\seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\store;
class SellerStoreController extends Controller
{
    public function index(){
        return view('seller.store.create');
    }
    public function manage(){
        $uderId = auth()->user()->id;
        $stores = store::where('user_id', $uderId)->get();
        return view('seller.store.manage', compact('stores'));
    }
    public function store(Request $request){
        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_slug' => 'required|string|max:255|unique:stores,slug',
            'detail' => 'required|string',
        ]);
        store::create([
            'store_name' => $request->store_name,
            'slug' => $request->store_slug,
            'detail' => $request->detail,
            'user_id' => auth()->user()->id,
        ]);
        return redirect()->back()->with('success', 'Store created successfully.');
    }
}
