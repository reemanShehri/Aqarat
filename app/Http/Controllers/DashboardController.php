<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Category;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    //
// public function index()
// {
//     // جلب كل الأصناف
//     $categories = Category::all();

//     // جلب آخر 6 عقارات مضافة، يمكن تعديل الرقم حسب الحاجة
//     $properties = Property::latest()->take(6)->get();

//     // جلب جميع الاستفسارات (inquiries) أو حسب المستخدم المسجل، حالياً مصفوفة فارغة
//     $inquiries = Inquiry::all(); // إذا حاب تجيب كل الاستفسارات
//     // أو حسب المستخدم: $inquiries = auth()->user()->inquiries;

//     $myInquiries= auth()->user()->inquiries; // استفسارات العقارات الخاصة بالمستخدم المسجل
//     return view('dashboard', compact('categories', 'properties', 'inquiries','myInquiries'));
// }



public function index()
{
    $user = auth()->user();

    $categories = Category::all();
    $properties = Property::where('user_id', $user->id)->get();
  $inquiries = Inquiry::all(); // إذا حاب تجيب كل الاستفسارات

    // استعلام يجلب الاستفسارات فقط على العقارات التي يملكها المستخدم الحالي
    $myInquiries = Inquiry::whereIn('property_id', $properties->pluck('id'))
        ->with(['property', 'user'])
        ->latest()
        ->get();

    return view('dashboard', compact('categories','properties','myInquiries','inquiries'));
}


}
