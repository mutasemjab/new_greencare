<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    /**
     * Shared by the admin form and the vendor's own profile page.
     * $admin = true also allows is_active / sort_order.
     */
    public static function save(Request $request, Vendor $vendor, bool $admin = false): Vendor
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'name_en'        => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'description_en' => 'nullable|string',
            'phone'          => 'required|string|max:20|unique:vendors,phone,' . ($vendor->id ?? 'NULL'),
            'email'          => 'nullable|email|max:255',
            'address'        => 'nullable|string|max:255',
            'password'       => ($vendor->exists ? 'nullable' : 'required') . '|string|min:6',
            'logo'           => 'nullable|image|max:2048',
            'cover'          => 'nullable|image|max:4096',
            'sort_order'     => 'nullable|integer|min:0',
        ]);

        foreach (['logo', 'cover'] as $field) {
            if ($request->hasFile($field)) {
                if ($vendor->$field) {
                    Storage::disk('public')->delete($vendor->$field);
                }
                $data[$field] = $request->file($field)->store('vendors', 'public');
            }
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($admin) {
            $data['is_active']  = $request->boolean('is_active');
            $data['sort_order'] = $data['sort_order'] ?? 0;
        } else {
            unset($data['sort_order']);
        }

        $vendor->fill($data)->save();

        return $vendor;
    }

    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('vendor-table'), 403);

        $query = Vendor::withCount(['products', 'orders'])->orderBy('sort_order')->latest();

        if ($request->filled('search')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('phone', 'like', "%{$request->search}%"));
        }

        $vendors = $query->paginate(20)->withQueryString();

        return view('admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('vendor-add'), 403);

        return view('admin.vendors.form', ['vendor' => new Vendor(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('vendor-add'), 403);

        self::save($request, new Vendor(), true);

        return redirect()->route('admin.vendors.index')->with('success', 'تم إضافة المتجر بنجاح');
    }

    public function edit(Vendor $vendor)
    {
        abort_unless(auth()->user()->can('vendor-edit'), 403);

        return view('admin.vendors.form', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        abort_unless(auth()->user()->can('vendor-edit'), 403);

        self::save($request, $vendor, true);

        return redirect()->route('admin.vendors.index')->with('success', 'تم تعديل المتجر بنجاح');
    }

    public function destroy(Vendor $vendor)
    {
        abort_unless(auth()->user()->can('vendor-delete'), 403);

        // Deleting a vendor cascades to its products; refuse while it still has any.
        if ($vendor->products()->exists()) {
            return back()->with('error', 'لا يمكن حذف متجر لديه منتجات، قم بتعطيله بدلاً من ذلك');
        }

        foreach (['logo', 'cover'] as $field) {
            if ($vendor->$field) {
                Storage::disk('public')->delete($vendor->$field);
            }
        }
        $vendor->delete();

        return redirect()->route('admin.vendors.index')->with('success', 'تم حذف المتجر');
    }
}
