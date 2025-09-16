<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
 public function create()
    {
        return view('contact.create');
    }

    // تخزين الرسالة
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'message' => 'required|string|max:2000',
        ]);


        Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
        'user_id' => auth()->id(), // 🟢 هون بنحط اليوزر الحالي
    ]);
        // Contact::create($request->only('name', 'email', 'message'));

        return redirect()->back()->with('success', 'Message sent successfully!');
    }

    // عرض الرسائل (للأدمن)
    public function index()
    {
        $messages = Contact::latest()->paginate(10);
        return view('admin.contacts.index', compact('messages'));
    }
}
