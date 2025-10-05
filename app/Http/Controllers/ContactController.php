<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

class ContactController extends Controller
{
    public function show() {
        return view('contact');
    }

  public function send(Request $request) {
    $request->validate([
        'name'    => 'required|string|max:100',
        'email'   => 'required|email',
        'message' => 'required|string|max:1000',
    ]);

    $adminEmail = 'rohitsarker121@gmail.com';

    Mail::send([], [], function ($message) use ($request, $adminEmail) {
        $body = 
            'Name: ' . e($request->name) . '<br>' .
            'Email: ' . e($request->email) . '<br>' .
            'Message: <br>' . nl2br(e($request->message));

        $message->to($adminEmail)
                ->from($request->email, $request->name)
                ->subject('New Contact Form Submission')
                ->html($body); 
    });

    return back()->with('success', 'Your message has been sent successfully!');
}


}
