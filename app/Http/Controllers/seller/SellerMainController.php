<?php

namespace App\Http\Controllers\seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SellerMainController extends Controller
{
    public function index(){
        return view('seller.vendor');
    }
    public function manage(){
        return view('seller.orderhistory');
    }
    public function setting(){
        return view('seller.orderhistory');
    }
}
