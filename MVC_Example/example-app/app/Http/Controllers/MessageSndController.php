<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MessageSndController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $user = \Illuminate\Support\Facades\Auth::user();

        if (!$user) {
            return redirect()->back()->with('error', 'You must be logged in to send a message.');
        }

        $data = [
            'name' => $user->name,
            'email' => $user->email,
            'message' => $request->input('message'),
        ];

        Mail::send([], [], function ($message) use ($data) {
            $message->to('alexandresoliman123@gmail.com')
                ->subject('Contact Message from ' . $data['name'])
                ->html('<p>' . nl2br(e($data['message'])) . '</p>');
            $message->from($data['email'], $data['name']);
        });

        return redirect()->back()->with('success', 'Message envoyé avec succès.');
    }
}