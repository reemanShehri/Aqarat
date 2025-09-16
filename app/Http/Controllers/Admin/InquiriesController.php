<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiriesController extends Controller
{
    // عرض كل الاستفسارات
    public function index()
    {
        $inquiries = Inquiry::with(['user', 'property'])->latest()->paginate(15);
        return view('admin.inquiries.index', compact('inquiries'));
    }

    // تعديل حالة الاستفسار
    public function edit(Inquiry $inquiry)
    {
        return view('admin.inquiries.edit', compact('inquiry'));
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'status' => 'required|in:pending,answered,closed', // اضبط الحالات حسب ما تريد
        ]);

        $inquiry->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry updated successfully.');
    }

    // حذف الاستفسار
    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();
        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry deleted successfully.');
    }
}
