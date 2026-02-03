<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminMainController extends Controller
{
    public function index()
    {
        return view('admin/admine');
    }
    public function setting()
    {
        return view('admin/setting');
    }
    public function manage_users()
    {  
        return view('admin/manage/user'); 
    }
    public function manage_stores()
    {
        return view('admin/manage/store');
    }
    public function cart_history()
    {
        return view('admin/cart/history');
    }
    public function order_history()
    {
        return view('admin/order/history');
    }

}
