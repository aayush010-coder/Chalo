<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;

class TestMailController extends Controller
{
    public function send()
    {
        Mail::raw('Hello! This is a test email from your Laravel app.', function ($message) {
            $message->to('receiver_email@gmail.com') // 🔁 apna email yahan likh
                    ->subject('✅ Laravel Mail Test');
        });

        return "📧 Test mail sent successfully!";
    }
}
