<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingAdminController extends Controller
{
    public function index(): View
    {
        $settings = Setting::whereIn('group', ['general', 'marketplace', 'seo'])
            ->get()
            ->groupBy('group');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $urlKeys = ['shopee_store_url', 'tiktok_shop_url', 'tiktok_account_url', 'instagram_url', 'facebook_url'];
        $data = $request->except('_token');

        foreach ($data as $key => $value) {
            if (in_array($key, $urlKeys) && $value && ! str_starts_with($value, 'http')) {
                $value = 'https://'.$value;
            }

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
