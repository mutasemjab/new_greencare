<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StoreCategory;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('product-table')) {
            abort(403);
        }

        $query = Product::with('category', 'vendor')->latest();

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('category_id')) {
            $query->where('store_category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $products   = $query->paginate(20)->withQueryString();
        $categories = StoreCategory::active()->get();
        $vendors    = Vendor::orderBy('sort_order')->get();

        return view('admin.store.products.index', compact('products', 'categories', 'vendors'));
    }

    public function create()
    {
        if (!auth()->user()->can('product-add')) {
            abort(403);
        }

        $categories = StoreCategory::active()->get();
        $vendors    = Vendor::orderBy('sort_order')->get();

        return view('admin.store.products.create', compact('categories', 'vendors'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('product-add')) {
            abort(403);
        }

        $data = $request->validate([
            'vendor_id'         => 'required|exists:vendors,id',
            'store_category_id' => 'required|exists:store_categories,id',
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'stock'             => 'required|integer|min:0',
            'images'            => 'nullable|array',
            'images.*'          => 'image|max:2048',
            'is_active'         => 'boolean',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('store/products', 'public');
            }
        }

        $data['images']    = $imagePaths ?: null;
        $data['is_active'] = $request->boolean('is_active', true);

        Product::create($data);

        return redirect()->route('admin.store.products.index')
            ->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function edit(Product $product)
    {
        if (!auth()->user()->can('product-edit')) {
            abort(403);
        }

        $categories = StoreCategory::active()->get();
        $vendors    = Vendor::orderBy('sort_order')->get();

        return view('admin.store.products.edit', compact('product', 'categories', 'vendors'));
    }

    public function update(Request $request, Product $product)
    {
        if (!auth()->user()->can('product-edit')) {
            abort(403);
        }

        $data = $request->validate([
            'vendor_id'         => 'required|exists:vendors,id',
            'store_category_id' => 'required|exists:store_categories,id',
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'stock'             => 'required|integer|min:0',
            'images'            => 'nullable|array',
            'images.*'          => 'image|max:2048',
            'is_active'         => 'boolean',
        ]);

        $existingImages = $product->images ?? [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $existingImages[] = $image->store('store/products', 'public');
            }
        }

        // handle deleted images
        if ($request->filled('deleted_images')) {
            foreach ($request->deleted_images as $path) {
                Storage::disk('public')->delete($path);
                $existingImages = array_filter($existingImages, fn($img) => $img !== $path);
            }
        }

        $data['images']    = array_values($existingImages) ?: null;
        $data['is_active'] = $request->boolean('is_active', false);

        $product->update($data);

        return redirect()->route('admin.store.products.index')
            ->with('success', 'تم تعديل المنتج بنجاح');
    }

    public function destroy(Product $product)
    {
        if (!auth()->user()->can('product-delete')) {
            abort(403);
        }

        foreach ($product->images ?? [] as $image) {
            Storage::disk('public')->delete($image);
        }
        $product->delete();

        return redirect()->route('admin.store.products.index')
            ->with('success', 'تم حذف المنتج');
    }
}
