<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private function vendor()
    {
        return auth('vendor')->user();
    }

    private function own(Order $order): Order
    {
        abort_unless((int) $order->vendor_id === (int) $this->vendor()->id, 404);
        return $order;
    }

    public function dashboard()
    {
        $vendor = $this->vendor();

        $stats = [
            'products'  => $vendor->products()->count(),
            'pending'   => $vendor->orders()->where('status', 'pending')->count(),
            'orders'    => $vendor->orders()->count(),
            'revenue'   => $vendor->orders()->where('status', 'delivered')->sum('total'),
        ];

        $orders = $vendor->orders()->with('user')->latest()->take(10)->get();

        return view('vendor_panel.dashboard', compact('stats', 'orders'));
    }

    public function index(Request $request)
    {
        $query = $this->vendor()->orders()->with(['user', 'address'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('id', $request->search)
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$request->search}%")
                      ->orWhere('phone', 'like', "%{$request->search}%"));
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('vendor_panel.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->own($order)->load(['user', 'address.deliveryZone', 'deliveryZone', 'items.product']);

        return view('vendor_panel.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->own($order);

        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }
}
