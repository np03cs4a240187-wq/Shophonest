<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ShopController extends Controller
{
    public function home()
    {
        $product = DB::table('products')->where('id', 1)->first();
        $offers = $this->offers(1);
        $history = DB::table('price_history')
            ->join('offers', 'offers.id', '=', 'price_history.offer_id')
            ->where('offers.product_id', 1)
            ->selectRaw('price_history.recorded_on, MIN(price_history.price) AS price')
            ->groupBy('price_history.recorded_on')
            ->orderBy('price_history.recorded_on')
            ->get();

        return view('home', compact('product', 'offers', 'history'));
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $products = DB::table('products')
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($search) use ($query) {
                    $search->where('name', 'like', "%{$query}%")
                        ->orWhere('brand', 'like', "%{$query}%")
                        ->orWhere('model', 'like', "%{$query}%");
                });
            })
            ->when($category !== '', fn ($builder) => $builder->where('category', $category))
            ->get();

        foreach ($products as $product) {
            $product->offers = $this->offers($product->id);
        }

        return view('search', compact('products', 'query', 'category'));
    }

    public function product(int $id)
    {
        $product = DB::table('products')->where('id', $id)->firstOrFail();
        $offers = $this->offers($id);
        $specs = DB::table('product_specs')->where('product_id', $id)->get();
        $reviews = DB::table('reviews')
            ->join('offers', 'offers.id', '=', 'reviews.offer_id')
            ->where('offers.product_id', $id)
            ->where('reviews.is_hidden', 0)
            ->select('reviews.*')
            ->get();

        return view('product', compact('product', 'offers', 'specs', 'reviews'));
    }

    public function about()
    {
        return view('about');
    }

    public function saved()
    {
        $user = session('laravel_user');
        if (!$user) {
            return redirect()->route('login')->with('message', 'Please log in first.');
        }

        $products = DB::table('saved_products')
            ->join('products', 'products.id', '=', 'saved_products.product_id')
            ->where('saved_products.user_id', $user['id'])
            ->select('products.*')
            ->get();

        foreach ($products as $product) {
            $product->offers = $this->offers($product->id);
        }

        return view('saved', compact('products'));
    }

    public function toggleSaved(int $id)
    {
        $user = session('laravel_user');
        if (!$user) {
            return redirect()->route('login')->with('message', 'Please log in first.');
        }

        $existing = DB::table('saved_products')
            ->where('user_id', $user['id'])
            ->where('product_id', $id)
            ->exists();

        if ($existing) {
            DB::table('saved_products')->where('user_id', $user['id'])->where('product_id', $id)->delete();
        } else {
            DB::table('saved_products')->insert(['user_id' => $user['id'], 'product_id' => $id]);
        }

        return back();
    }

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = DB::table('users')->where('email', $credentials['email'])->first();
        if (!$user || !Hash::check($credentials['password'], $user->password_hash)) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        $request->session()->put('laravel_user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect()->route('home');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $role = DB::table('users')->count() === 0 ? 'admin' : 'user';
        $id = DB::table('users')->insertGetId([
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'role' => $role,
        ]);

        $request->session()->put('laravel_user', [
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $role,
        ]);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('laravel_user');
        return redirect()->route('home');
    }

    private function offers(int $productId)
    {
        $offers = DB::table('offers')
            ->join('sellers', 'sellers.id', '=', 'offers.seller_id')
            ->leftJoin('reviews', function ($join) {
                $join->on('reviews.offer_id', '=', 'offers.id')->where('reviews.is_hidden', 0);
            })
            ->where('offers.product_id', $productId)
            ->select('offers.*', 'sellers.name as seller')
            ->selectRaw('AVG(reviews.rating) AS rating')
            ->selectRaw('COUNT(reviews.id) AS review_count')
            ->selectRaw('AVG(reviews.suspicious_score) AS suspicious')
            ->selectRaw('COUNT(reviews.suspicious_score) AS scored_count')
            ->groupBy('offers.id', 'offers.product_id', 'offers.seller_id', 'offers.price', 'sellers.name')
            ->orderBy('offers.price')
            ->get();

        foreach ($offers as $offer) {
            $offer->price = (float) $offer->price;
            $scored = (int) $offer->scored_count;
            $offer->credibility = $scored ? $this->credibility((float) $offer->suspicious, $scored) : null;
        }

        return $offers;
    }

    private function credibility(float $suspicious, int $count)
    {
        $middle = (int) round(100 * (1 - $suspicious));
        $margin = (int) round(20 / sqrt($count));
        $label = $middle >= 65 ? 'Few warning signs' : ($middle >= 45 ? 'Some warning signs' : 'Several warning signs');

        return [
            'middle' => $middle,
            'low' => max(0, $middle - $margin),
            'high' => min(100, $middle + $margin),
            'label' => $label,
        ];
    }
}
