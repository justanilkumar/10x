<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    /**
     * Handle the contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function send(Request $request): RedirectResponse
    {
        // Validate incoming data
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:30',
            'message' => 'required|string',
        ]);

        // Send email to the platform owner
        Mail::to('anilgravitydestroyer@gmail.com')->send(new ContactMail($validated));

        // Redirect back to the contact section with a flash success message
        $redirectUrl = explode('#', url()->previous())[0] . '#contact-section';
        return redirect()->to($redirectUrl)->with('status', 'Your query has been sent. We will get back to you shortly.');
    }
}
