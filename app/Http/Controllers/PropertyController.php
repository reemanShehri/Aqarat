<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    // عرض كل العقارات
    // public function index()
    // {
    //     $properties = Property::latest()->paginate(10);
    //     return view('properties.index', compact('properties'));
    // }


    public function index(Request $request)
{
    $query = Property::query();

    // البحث حسب الكاتيجوري
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    // البحث حسب السعر (أقل من أو يساوي)
    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    $properties = $query->latest()->paginate(9);

    $categories = \App\Models\Category::all();

    return view('properties.index', compact('properties', 'categories'));
}


    // صفحة إضافة عقار جديد
    public function create()
    {
        $categories = Category::all();
        return view('properties.create', compact('categories'));
    }

    // تخزين العقار في قاعدة البيانات
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
'status' => 'required|in:rent,for_sale,sold',
          'location' => 'required|string|max:255',
'image' => 'nullable|image|max:2048'
        ]);

        $property = new Property();
        $property->user_id = Auth::id();
        $property->category_id = $request->category_id;
        $property->title = $request->title;
        $property->description = $request->description;
        $property->price = $request->price;
        $property->status = $request->status;
        $property->location = $request->location;



if ($request->hasFile('image')) {
    $filename = time().'_'.$request->file('image')->getClientOriginalName();
    $request->file('image')->move(public_path('properties'), $filename);
    $property->image = 'properties/' . $filename;
}


        $property->save();

        return redirect()->route('p.index')->with('success', 'Property added successfully!');
    }


    public function show(Property $property)
    {
        return view('properties.show', compact('property'));
    }


    public function edit(Property $property)
    {
        $categories = Category::all();
        return view('properties.edit', compact('property', 'categories'));
    }

    // تحديث العقار
    public function update(Request $request, Property $property)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
'status' => 'required|in:rent,for_sale,sold',             'location' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048'
        ]);

        $property->category_id = $request->category_id;
        $property->title = $request->title;
        $property->description = $request->description;
        $property->price = $request->price;
        $property->status = $request->status;
        $property->location = $request->location;

  if ($request->hasFile('image')) {
    // حذف الصورة القديمة
    if ($property->image && file_exists(public_path($property->image))) {
        unlink(public_path($property->image));
    }

    $file = $request->file('image');
    $filename = time() . '_' . $file->getClientOriginalName();

    // تأكد أن المجلد موجود
    $destination = public_path('properties');
    if (!file_exists($destination)) {
        mkdir($destination, 0755, true);
    }

    $file->move($destination, $filename);
    $property->image = 'properties/' . $filename;
}


        $property->save();

        return redirect()->route('p.index')->with('success', 'Property updated successfully!');
    }

    // حذف العقار
     public function destroy(Property $property)
{
    if ($property->image) {
        $images = json_decode($property->image, true); // رجّع كمصفوفة
        if (is_array($images)) {
            foreach ($images as $image) {
                Storage::disk('public')->delete($image);
            }
        } else {
            // حالة صورة وحدة محفوظة كنص
            Storage::disk('public')->delete($property->image);
        }
    }

    $property->delete();

    return redirect()->route('p.index')->with('success', ' deleted successfully!');
}
}
