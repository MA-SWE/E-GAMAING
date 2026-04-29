<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // ضروري جداً لإصلاح خطأ الحذف والرفع
class GameController extends Controller
{
    public function index()
    {
        $games = Game::latest()->get()->unique('title');
        return view('games_index', compact('games'));
    }

    // 2. صفحة السلة - الحل النهائي لعدم الانهيار
    public function cart()
    {
        // لازم نجيب الألعاب هنا كمان لأن layouts.app يحتاجها
        $games = Game::latest()->get()->unique('title');
        
        return view('cart', compact('games'));
    }

    // 3. إضافة للسلة
    public function addToCart($id)
    {
        $game = Game::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "title" => $game->title,
                "quantity" => 1,
                "price" => $game->price,
                "image" => $game->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'تمت الإضافة للسلة!');
    }

    // 4. تحديث الكمية في السلة
    public function updateCart(Request $request)
    {
        if($request->id && $request->quantity) {
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'تم تحديث الكمية');
        }
    }

    // 5. حذف عنصر من السلة
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'تم الحذف من السلة');
        }
    }

    // 6. صفحة تفاصيل اللعبة (برضه نرسل $games عشان الـ Layout)
    public function show($id)
    {
        $game = Game::findOrFail($id);
        $games = Game::latest()->get()->unique('title');
        return view('game_details', compact('game', 'games'));
    }

    // 7. لوحة التحكم (Dashboard)
    public function dashboard()
    {
        $games = Game::all();
        return view('admin.dashboard', compact('games'));
    }

    // 8. حفظ لعبة جديدة
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required',
            'price'       => 'required|numeric',
            'category'    => 'required', 
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('games_thumbnails', 'public');
            $validated['image'] = $path;
        }

        Game::create($validated);
        return redirect()->back()->with('success', 'تم إضافة اللعبة بنجاح!');
    }

    // 9. حذف لعبة من النظام
    public function destroy($id)
    {
        $game = Game::findOrFail($id);
        if ($game->image) {
            Storage::disk('public')->delete($game->image);
        }
        $game->delete();
        return redirect()->back()->with('success', 'تم الحذف بنجاح');
    }
}