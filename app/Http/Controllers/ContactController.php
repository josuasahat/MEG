<?php

namespace App\Http\Controllers;

use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'service_needed' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'message.required' => 'Pesan wajib diisi.',
        ]);

        $contactMessage = ContactMessage::create($validated);

        try {
            $adminEmail = config('mail.admin_address', config('mail.from.address'));
            if ($adminEmail) {
                Mail::to($adminEmail)->send(new NewContactMessage($contactMessage));
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email notifikasi pesan kontak: ' . $e->getMessage());
        }

        return back()->with('success', 'Pesan Anda berhasil dikirim. Tim kami akan segera merespons.');
    }
}
