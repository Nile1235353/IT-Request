<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function index() {
        // 🚨 Authorization: Admin role ရှိသူသာ ဝင်ခွင့်ပြုပါ
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Access Denied: Only administrators can view user list.');
        }

        // Database ကနေ User အားလုံးကို ဆွဲထုတ်ပြီး paginate လုပ်ပါ
        $users = User::orderBy('name')->paginate(10); 

        // View ကို Data ပို့ပါ
        return view('auth.userlist', compact('users'));
    }
}
