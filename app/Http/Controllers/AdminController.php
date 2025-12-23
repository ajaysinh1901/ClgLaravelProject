<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ContactMessage;

class AdminController extends Controller
{
    public function contactMessages()
    {
        $messages = ContactMessage::latest()->get();
        return view('admin.contact-messages', compact('messages'));
    }

    public function orders()
    {
        $orders = \App\Models\Order::with('orderItems.product')->latest()->get();
        return view('admin.orders', compact('orders'));
    }
}
