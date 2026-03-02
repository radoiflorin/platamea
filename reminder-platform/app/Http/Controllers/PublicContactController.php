<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'hp' => ['present', 'max:0'],
        ]);

        $recipient = config('mail.contact_to', config('mail.from.address'));

        Mail::to($recipient)->queue(new ContactMessageMail($data));

        return back()->with('status', 'Mesaj trimis. Iti multumim!');
    }
}
