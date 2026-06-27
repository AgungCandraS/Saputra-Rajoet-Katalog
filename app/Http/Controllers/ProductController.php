<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->get();

        $featured = Product::with(['category', 'images', 'variants'])
            ->active()
            ->featured()
            ->limit(4)
            ->get();

        if ($featured->isEmpty()) {
            $featured = Product::with(['category', 'images', 'variants'])
                ->active()
                ->latest()
                ->limit(4)
                ->get();
        }

        $latest = Product::with(['category', 'images'])
            ->active()
            ->latest()
            ->limit(8)
            ->get();

        return view('pages.home', compact('banners', 'featured', 'latest'));
    }

    public function catalog(Request $request)
    {
        $query = Product::with(['category', 'images', 'variants'])->active();

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('category')) {
            $category = (string) $request->input('category');
            $query->whereHas('category', fn ($q) => $q->where('slug', $category));
        }

        if ($request->filled('color')) {
            $color = (string) $request->input('color');
            $query->whereHas('variants', fn ($q) => $q->where('color', $color));
        }

        // Sorting
        $sort = (string) $request->input('sort', 'newest');
        switch ($sort) {
            case 'price-asc': $query->orderBy('price', 'asc');
                break;
            case 'price-desc': $query->orderBy('price', 'desc');
                break;
            case 'popular': $query->orderBy('views_count', 'desc');
                break;
            default: $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);
        $categories = ProductCategory::active()->withCount('products')->get();

        return view('pages.catalog', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->increment('views_count');
        $product->load(['category', 'images', 'variants']);

        $related = Product::with(['category', 'images'])
            ->active()
            ->where('product_category_id', $product->product_category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        $whatsapp_service = new WhatsAppService;
        $whatsapp_link = $whatsapp_service->generateProductInquiryMessage($product);
        $tiktok_account = Setting::get('tiktok_account_url', '#');
        $shopee_url = $product->shopee_url ?: Setting::get('shopee_store_url', '#');
        $tiktok_shop_url = $product->tiktok_shop_url ?: Setting::get('tiktok_shop_url', '#');

        return view('pages.product-detail', compact('product', 'related', 'whatsapp_link', 'tiktok_account', 'shopee_url', 'tiktok_shop_url'));
    }
}
