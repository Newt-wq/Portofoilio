<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        // Pesan berhasil dikirim (di sini bisa ditambahkan logic kirim email)
        return redirect()->route('contact')->with('success', 'Pesan berhasil dikirim! Terima kasih.');
    }
}
