<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => ProductCategory::count(),
            'hero_slides' => Banner::count(),
            'new_messages' => ContactMessage::where('is_read', false)->count(),
            'total_views' => Product::sum('views_count'),
        ];

        $latest_products = Product::with('category')->latest()->take(5)->get();
        $latest_messages = ContactMessage::latest()->take(5)->get();

        return view('dashboard', compact('stats', 'latest_products', 'latest_messages'));
    }
}
