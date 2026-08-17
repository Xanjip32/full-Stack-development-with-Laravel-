<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    //
    public function home()
    {
        $products = Product::latest()->get();

        return view('frontend.home', compact('products'));
    }

    public function terms()
    {
        return view('frontend.terms');
    }

    public function policy()
    {
        return view('frontend.policy');
    }

    public function products(Request $request)
    {
        $q = $request->q;
        if ($q) {
            $products = Product::where('name', 'like', "%$q%")->latest()->paginate(12);

            return view('frontend.products', compact('products', 'q'));
        }
        $products = Product::latest()->paginate(12);

        return view('frontend.products', compact('products'));
    }

    public function productDetail($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('dokan_id', $product->dokan_id)->where('id', '!=', $product->id)->latest()->limit(4)->get();

        return view('frontend.product-detail', compact('product', 'relatedProducts'));
    }
}
