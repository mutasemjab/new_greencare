<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\VendorController;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('vendor_panel.profile', ['vendor' => auth('vendor')->user()]);
    }

    public function update(Request $request)
    {
        $vendor = auth('vendor')->user();

        // same fields/validation as the admin form, minus is_active / sort_order (admin-only)
        VendorController::save($request, $vendor);

        return back()->with('success', 'تم تحديث معلومات المتجر');
    }
}
