<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $properties = Property::with(['user', 'images'])->latest()->take(6)->get();
        $categories = Category::all();
        $wishlistIds = Auth::check() ? Wishlist::where('user_id', Auth::id())->pluck('property_id')->toArray() : [];
        return view('website.index', compact('properties', 'categories', 'wishlistIds'));
    }

    public function about()
    {
        return view('website.about');
    }

    public function contact()
    {
        return view('website.contact');
    }

    public function wishlist()
    {
        $wishlistItems = Wishlist::with(['property.user', 'property.images'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        return view('website.wishlist', compact('wishlistItems'));
    }
}
