<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ContactRequest;
use App\Mail\ContactMessage;
use App\Models\SchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('frontend/Contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $recipient = SchoolProfile::current()->email ?: config('mail.from.address');

        Mail::to($recipient)->send(new ContactMessage($data));

        return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}
