<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'order_index'];

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}
