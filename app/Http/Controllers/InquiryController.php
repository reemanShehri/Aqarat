<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class InquiryController extends Controller
{
    public function store(Request $request, Property $property)
    {


        
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Inquiry::create([
            'user_id' => Auth::id(),
            'property_id' => $property->id,
            'message' => $request->message,
            'status' => 'pending', // يمكن تعديل القيمة الافتراضية حسب المشروع
        ]);

        return redirect()->back()->with('success', 'Your inquiry has been submitted successfully.');
    }





     public function edit(Inquiry $inquiry)
    {
        return view('inquiries.edit', compact('inquiry'));
    }

    // Update inquiry
    public function update(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'message' => 'nullable|string',
        ]);

        $inquiry->update([
            'status' => $request->status,
            'message' => $request->message,
        ]);

        return redirect()->route('dashboard')->with('success', 'Inquiry updated successfully.');
    }

    // Delete inquiry
    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();
        return redirect()->route('dashboard')->with('success', 'Inquiry deleted successfully.');
    }
}
