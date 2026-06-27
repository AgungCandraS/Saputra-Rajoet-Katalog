<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create([
            'name' => $data['name'],
            'email' => $request->input('email', 'visitor@saputrarajoet.local'),
            'phone' => $data['phone'],
            'subject' => 'Pesan dari halaman kontak',
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Pesan Anda berhasil terkirim. Kami akan segera menghubungi Anda kembali.');
    }
}
