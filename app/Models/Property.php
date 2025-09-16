<?php

namespace App\Models;

use App\Models\User;
use App\Models\Inquiry;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    //

      protected $fillable = ['user_id','category_id','title','description','price','status','location','images'];

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function favorites() { return $this->hasMany(Favorite::class); }
    public function inquiries() { return $this->hasMany(Inquiry::class); }
}
