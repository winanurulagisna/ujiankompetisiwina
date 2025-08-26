<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        return response()->json(Message::orderByDesc('created_at')->limit(20)->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:150',
            'subject' => 'nullable|string|max:150',
            'content' => 'required|string|max:2000',
        ]);

        $message = Message::create($validated);
        return response()->json($message, 201);
    }
}


