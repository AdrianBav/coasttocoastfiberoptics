<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'min:10', 'max:40'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
        ]);

        Mail::to(config('services.contact.recipient'))->send(new ContactMessage($data));

        return response()->json(['message' => 'Thank you for contacting us!', 'status' => 1]);
    }
}
