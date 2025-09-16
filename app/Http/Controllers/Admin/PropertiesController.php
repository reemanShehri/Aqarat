<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Property;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class PropertiesController extends Controller
{
    // عرض كل العقارات
    public function index()
    {
        $properties = Property::with('user', 'category')->latest()->paginate(10);
        return view('admin.properties.index', compact('properties'));
    }

    // صفحة إضافة عقار جديد
    public function create()
    {
        $categories = Category::all();
        return view('admin.properties.create', compact('categories'));
    }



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


        $property->save();// الآن سيتم حفظ الصورة في الداتا بيز

    return redirect()->route('admin.properties.index')->with('success', 'Property created successfully.');
}


    // صفحة تعديل العقار
    public function edit(Property $property)
    {
        $categories = Category::all();
        return view('admin.properties.edit', compact('property', 'categories'));
    }

    // تحديث العقار
    public function update(Request $request, Property $property)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|in:for_sale,sold,rent',
            'location' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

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

        $property->update($data);

        return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully.');
    }

    // حذف العقار
    public function destroy(Property $property)
    {
        if($property->image) {
            Storage::disk('public')->delete($property->image);
        }

        $property->delete();
        return redirect()->route('admin.properties.index')->with('success', 'Property deleted successfully.');
    }
}
