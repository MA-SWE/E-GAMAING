<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game; // تأكدي من استدعاء المودل

class DashboardController extends Controller
{
    // 1. لازم يكون الاسم dashboard (نفس اللي في الـ Route)
    public function dashboard()
    {
        $games = Game::all();
        return view('admin.dashboard', compact('games'));
    }

    // 2. لازم يكون الاسم store (نفس اللي في الـ Route)
    public function store(Request $request)
    {
        // كود الحفظ هنا
        return redirect()->back()->with('success', 'تم الحفظ');
    }
}