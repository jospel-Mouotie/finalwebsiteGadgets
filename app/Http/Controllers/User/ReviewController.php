<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'comment' => 'required|string|min:5|max:1000',
            'rating' => 'required|integer|between:1,5',
        ]);

        // Vérifier si l'utilisateur a déjà laissé un avis
        $existingReview = Review::where('user_id', Auth::id())
                              ->where('product_id', $product->id)
                              ->first();

        if ($existingReview) {
            return back()
                ->withInput()
                ->with('error', 'Vous avez déjà laissé un avis pour ce produit.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'comment' => $request->comment,
            'rating' => $request->rating,
        ]);

        return back()
            ->with('success', 'Merci pour votre avis! Il est maintenant visible par les autres utilisateurs.');
    }

    public function destroy(Review $review)
    {
        // Vérifier que l'utilisateur est bien l'auteur de l'avis ou est admin
        if (!Auth::check() || (Auth::id() !== $review->user_id && !Auth::user()->isAdmin())) {
            abort(403, 'Action non autorisée');
        }

        $review->delete();

        return back()
            ->with('success', 'L\'avis a été supprimé avec succès.');
    }
}
