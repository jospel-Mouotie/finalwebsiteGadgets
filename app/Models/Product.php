<?php
namespace App\Models;

use App\Models\Review;
use App\Models\Category;
use App\Models\Promotion;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'category_id', 'stock'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function mainImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_main', true);
    }

    public function promotion()
    {
        return $this->hasOne(Promotion::class);
    }

    public function getDiscountedPriceAttribute()
    {
        if ($this->promotion && now()->between(
            $this->promotion->start_date,
            $this->promotion->end_date
        )) {
            return $this->price * (1 - $this->promotion->discount / 100);
        }
        return $this->price;
    }




public function scopeFilter($query, array $filters)
{
    $query->when($filters['search'] ?? false, function ($query, $search) {
        $query->where('name', 'like', '%'.$search.'%')
              ->orWhere('description', 'like', '%'.$search.'%');
    });

    $query->when($filters['category'] ?? false, function ($query, $category) {
        $query->where('category_id', $category);
    });

    $query->when($filters['min_price'] ?? false, function ($query, $minPrice) {
        $query->where('price', '>=', $minPrice);
    });

    $query->when($filters['max_price'] ?? false, function ($query, $maxPrice) {
        $query->where('price', '<=', $maxPrice);
    });

    $query->when($filters['sort'] ?? false, function ($query, $sort) {
        if ($sort === 'price_asc') {
            $query->orderBy('price');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('price');
        } elseif ($sort === 'newest') {
            $query->latest();
        } elseif ($sort === 'popular') {
            // Implémentez votre logique de popularité
            $query->orderByDesc('created_at');
        }
    });

    return $query;
}
public function reviews()
{
    return $this->hasMany(Review::class);
}

public function getMainImageUrlAttribute()
{
    if ($this->images->count() > 0) {
        // Prend la première image comme image principale si aucune n'est marquée comme 'main'
        $mainImage = $this->images->where('is_main', true)->first() ?? $this->images->first();
        return $mainImage->image_url;
    }
    return asset('images/default-product.png');
}



protected $with = ['category', 'images', 'promotion'];

public function getMainImageAttribute()
{
    return $this->images->where('is_main', true)->first() ?? $this->images->first();
}

}
