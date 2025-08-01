<?php

namespace App\Models;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'image']; // Ajout de 'image'

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Accessor pour l'URL complète de l'image
   public function getImageUrlAttribute()
{
    if ($this->image) {
        return asset('storage/'.$this->image);
    }
    
    return asset('images/default-category.jpg');
}

}
