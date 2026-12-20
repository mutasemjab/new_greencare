<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('order-table')) {
            abort(403);
        }

        $query = Order::with(['user', 'vendor', 'address', 'deliveryZone'])->latest();

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        $vendors = \App\Models\Vendor::orderBy('sort_order')->get();

        return view('admin.orders.index', compact('orders', 'vendors'));
    }

    public function show(Order $order)
    {
        if (!auth()->user()->can('order-table')) {
            abort(403);
        }

        $order->load(['user', 'vendor', 'address.deliveryZone', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        if (!auth()->user()->can('order-edit')) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }
}
