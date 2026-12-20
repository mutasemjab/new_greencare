<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StoreCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function vendor()
    {
        return auth('vendor')->user();
    }

    // Every product route goes through here so a vendor can never touch another vendor's product.
    private function own(Product $product): Product
    {
        abort_unless((int) $product->vendor_id === (int) $this->vendor()->id, 404);
        return $product;
    }

    private function rules(): array
    {
        return [
            'store_category_id' => 'required|exists:store_categories,id',
            'name'              => 'required|string|max:255',
            'name_en'           => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'description_en'    => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'stock'             => 'required|integer|min:0',
            'images'            => 'nullable|array',
            'images.*'          => 'image|max:2048',
        ];
    }

    public function index(Request $request)
    {
        $query = $this->vendor()->products()->with('category')->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $products = $query->paginate(20)->withQueryString();

        return view('vendor_panel.products.index', compact('products'));
    }

    public function create()
    {
        return view('vendor_panel.products.form', ['product' => new Product(['is_active' => true]), 'categories' => StoreCategory::active()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $paths = [];
        foreach ($request->file('images', []) as $image) {
            $paths[] = $image->store('store/products', 'public');
        }

        $data['images']    = $paths ?: null;
        $data['is_active'] = $request->boolean('is_active');

        $this->vendor()->products()->create($data);

        return redirect()->route('vendor.products.index')->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function edit(Product $product)
    {
        return view('vendor_panel.products.form', ['product' => $this->own($product), 'categories' => StoreCategory::active()->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $this->own($product);
        $data = $request->validate($this->rules());

        $images = $product->images ?? [];
        foreach ($request->file('images', []) as $image) {
            $images[] = $image->store('store/products', 'public');
        }
        // only delete paths that really belong to this product
        foreach (array_intersect((array) $request->deleted_images, $product->images ?? []) as $path) {
            Storage::disk('public')->delete($path);
            $images = array_diff($images, [$path]);
        }

        $data['images']    = array_values($images) ?: null;
        $data['is_active'] = $request->boolean('is_active');

        $product->update($data);

        return redirect()->route('vendor.products.index')->with('success', 'تم تعديل المنتج بنجاح');
    }

    public function destroy(Product $product)
    {
        $this->own($product);

        foreach ($product->images ?? [] as $image) {
            Storage::disk('public')->delete($image);
        }
        $product->delete();

        return redirect()->route('vendor.products.index')->with('success', 'تم حذف المنتج');
    }
}
