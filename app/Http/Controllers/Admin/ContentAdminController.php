<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentAdminController extends Controller
{
    public function index(): View
    {
        $banners = Banner::orderBy('sort_order')->get();

        return view('admin.content.index', compact('banners'));
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:1',
        ]);

        $path = $request->file('image')->store('banners', 'public');
        $lastOrder = Banner::max('sort_order') ?? 0;

        Banner::create([
            'image_url' => 'storage/'.$path,
            'title' => $request->title,
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? ($lastOrder + 1),
            'is_active' => true,
        ]);

        return back()->with('success', 'Foto carousel berhasil ditambahkan.');
    }

    public function destroyBanner(Banner $banner): RedirectResponse
    {
        if ($banner->image_url && file_exists(public_path($banner->image_url))) {
            unlink(public_path($banner->image_url));
        }
        $banner->delete();

        return back()->with('success', 'Foto carousel berhasil dihapus.');
    }
}
