<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::with(['user', 'images'])->latest()->paginate(9);
        $wishlistIds = Auth::check() ? Wishlist::where('user_id', Auth::id())->pluck('property_id')->toArray() : [];
        return view('website.properties', compact('properties', 'wishlistIds'));
    }

    public function show($id)
    {
        $property = Property::with(['user', 'images'])->findOrFail($id);
        $isLiked = Auth::check() ? Wishlist::where('user_id', Auth::id())->where('property_id', $id)->exists() : false;
        return view('website.property-details', compact('property', 'isLiked'));
    }

    public function create()
    {
        return view('website.add-property');
    }

    public function toggleWishlist(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        $userId = Auth::id();
        $wishlistItem = Wishlist::where('user_id', $userId)->where('property_id', $id)->first();

        if ($wishlistItem) {
            $wishlistItem->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'property_id' => $id
            ]);
            return response()->json(['status' => 'added']);
        }
    }
}
