<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\VendorResource;
use App\Http\Traits\ApiResponse;
use App\Models\StoreCategory;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    use ApiResponse;

    /**
     * Store entry point in the app: list of shops/companies.
     */
    public function index(Request $request)
    {
        $query = Vendor::active()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)]);

        if ($request->filled('search')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('name_en', 'like', "%{$request->search}%"));
        }

        // only shops that sell something in this category
        if ($request->filled('category_id')) {
            $query->whereHas('products', fn ($q) => $q->where('is_active', true)->where('store_category_id', $request->category_id));
        }

        $vendors = $query->paginate(20);

        return $this->success(VendorResource::collection($vendors)->response()->getData(true));
    }

    /**
     * Shop details + the categories it actually has products in.
     * Its products: GET store/products?vendor_id={id}[&category_id=]
     */
    public function show($id)
    {
        $vendor = Vendor::active()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->findOrFail($id);

        $vendor->setRelation('categories', StoreCategory::where('is_active', true)
            ->whereHas('products', fn ($q) => $q->where('vendor_id', $vendor->id)->where('is_active', true))
            ->orderBy('sort_order')
            ->get());

        return $this->success(new VendorResource($vendor));
    }
}
