<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
        'stock' => 'required|integer|min:0',
        'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $validated['slug'] = Str::slug($validated['name']);
    $product = Product::create($validated);

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $key => $image) {
            $path = $image->store('products', 'public'); // Stockage dans storage/app/public/products
            $product->images()->create([
                'image_path' => $path, // On stocke juste le chemin relatif
                'is_main' => $key === 0
            ]);
        }
    }

    return redirect()->route('admin.products.index')->with('success', 'Produit créé avec succès.');
}
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'stock' => $request->stock,
        ]);
        // Gestion des images supplémentaires
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->extension();
                $imagePath = $image->storeAs('public/products', $imageName);
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'products/' . $imageName,
                    'is_main' => false, // Par défaut, les nouvelles images ne sont pas principales
                ]);
            }
        }
        return redirect()->route('admin.products.index')->with('success', 'Produit mis à jour avec succès.');
    }
    public function destroy(Product $product)
    {
        // Supprimer les images associées
        foreach ($product->images as $image) {
            Storage::delete('public/' . $image->image_path);
            $image->delete();
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produit supprimé avec succès.');
    }
    public function setMainImage(ProductImage $image)
    {
        // Enlever l'ancienne image principale
        ProductImage::where('product_id', $image->product_id)
            ->where('is_main', true)
            ->update(['is_main' => false]);
        // Définir la nouvelle image principale
        $image->update(['is_main' => true]);
        return back()->with('success', 'Image principale mise à jour.');
    }
    public function deleteImage(ProductImage $image)
    {
        // Si c'est l'image principale, on ne peut pas la supprimer ? Ou alors on en choisit une autre ?
        // Ici, on supprime simplement et on ne gère pas de remplacement. A adapter.
        Storage::delete('public/' . $image->image_path);
        $image->delete();
        return back()->with('success', 'Image supprimée.');
    }
}
