<?php
namespace App\Models;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'comment', 'rating', 'title'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Formate la date de création
    public function getFormattedDateAttribute()
    {
        return $this->created_at->translatedFormat('d F Y');
    }

    // Vérifie si l'utilisateur peut modifier l'avis
    public function canBeModifiedBy($user)
    {
        return $user && ($user->id === $this->user_id || $user->isAdmin());
    }
}
