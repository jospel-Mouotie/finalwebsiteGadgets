<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'session_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getTotalAttribute()
    {
        // Utilisation de optional() pour éviter l'erreur si items est null
        return optional($this->items)->sum(function ($item) {
            // Vérification supplémentaire pour s'assurer que product existe
            return optional($item->product)->discounted_price * $item->quantity;
        }) ?? 0; // Valeur par défaut 0 si tout est null
    }
}
