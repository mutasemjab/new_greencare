<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function show_login_view()
    {
        return view('vendor_panel.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string',
            'password' => 'required|string',
        ], [
            'phone.required'    => 'رقم الهاتف مطلوب',
            'password.required' => 'كلمة المرور مطلوبة',
        ]);

        if (auth()->guard('vendor')->attempt(['phone' => $request->phone, 'password' => $request->password, 'is_active' => true])) {
            $request->session()->regenerate();
            return redirect()->route('vendor.dashboard');
        }

        return redirect()->route('vendor.showlogin')
            ->with('error', 'رقم الهاتف أو كلمة المرور غير صحيحة');
    }

    public function logout()
    {
        auth()->guard('vendor')->logout();

        return redirect()->route('vendor.showlogin');
    }
}
