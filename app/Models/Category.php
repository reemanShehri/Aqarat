<?php

namespace App\Models;

use App\Models\Property;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //


    protected $fillable = ['name'];

    public function properties() {
        return $this->hasMany(Property::class);

}

}
